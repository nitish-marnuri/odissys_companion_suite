from rest_framework.authentication import BaseAuthentication
from rest_framework.exceptions import AuthenticationFailed
from types import SimpleNamespace
from time import time
from core.laravel_api import laravel_get_data

# Lightweight in-process cache for Laravel GK ping results keyed by token.
# This reduces duplicate network calls and transient 4xx/5xx induced flakiness
# without changing Sanctum usage or relaxing Laravel-side authorization.
_PING_CACHE = {}
_PING_TTL_SEC = 30  # accept cached ping for 30 seconds
_STALE_GRACE_SEC = 15  # optional soft grace window to reuse slightly stale cache on transient failures

def _get_ping_with_cache(token: str):
    now = time()
    entry = _PING_CACHE.get(token)
    if entry and (now - entry["ts"]) <= _PING_TTL_SEC:
        return entry["data"]

    try:
        data = laravel_get_data("staff-hub/gatekeeper/ping", token)
        _PING_CACHE[token] = {"data": data, "ts": now}
        return data
    except Exception as e:
        # If we have a recent enough cached value, use it as a soft fallback to avoid UX bounce.
        if entry and (now - entry["ts"]) <= (_PING_TTL_SEC + _STALE_GRACE_SEC):
            return entry["data"]
        raise

class LaravelSanctumAuthentication(BaseAuthentication):
    """Authenticate via a forwarded Laravel Sanctum token.

    Expects an Authorization: Bearer <token> header. Uses the Laravel gatekeeper
    ping endpoint to both validate the token and retrieve role/school context.
    Returns a lightweight proxy user object (not a Django ORM User).
    """
    keyword = "bearer"

    def authenticate(self, request):
        auth_header = request.headers.get("Authorization")
        if not auth_header:
            return None  # let other authenticators (if any) run
        parts = auth_header.split(" ", 1)
        if len(parts) != 2 or parts[0].lower() != self.keyword:
            return None
        token = parts[1].strip()
        try:
            ping_data = _get_ping_with_cache(token)
        except Exception as e:
            # Propagate as an auth failure so DRF returns 401/403 accordingly.
            raise AuthenticationFailed(str(e))

        # Role derivation (gatekeepers only):
        # If the user has at least one gatekeeper school, mark as 'gatekeeper'.
        # Otherwise treat as plain 'user' even if Laravel marks them admin; admin alone
        # no longer grants implicit access to gatekeeper endpoints.
        #
        # To re-allow admins later, replace the two lines below with:
        #   is_gatekeeper = bool(ping_data.get('gatekeeper_schools'))
        #   role = 'gatekeeper' if is_gatekeeper else ('admin' if ping_data.get('is_admin') else 'user')
        is_gatekeeper = bool(ping_data.get("gatekeeper_schools"))
        role = "gatekeeper" if is_gatekeeper else "user"

        user = SimpleNamespace(
            id=ping_data.get("user_id"),
            email=None,  # not returned by ping currently
            type=ping_data.get("user_type"),
            role=role,
            is_authenticated=True,
            gatekeeper_context=ping_data,
        )
        # Attach context so downstream views can reuse without re-calling Laravel.
        request.gatekeeper_context = ping_data
        return (user, token)
