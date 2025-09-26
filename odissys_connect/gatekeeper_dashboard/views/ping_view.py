"""Story 0: Gatekeeper ping proxy.

Previously this view used DRF's default JWT auth, which tried to parse the incoming
Laravel Sanctum token as a JWT and raised:
  "Given token not valid for any token type".

For the proxy we disable Django-side authentication and simply forward the provided
Bearer token to Laravel. Laravel enforces the gatekeeper/admin role. Later stories
can introduce a dual-auth layer if we also issue Django JWTs.
"""

from rest_framework.views import APIView
from rest_framework.response import Response
from rest_framework.permissions import AllowAny
from gatekeeper_dashboard.authentication import LaravelSanctumAuthentication
from rest_framework import status
from core.laravel_api import laravel_get_data


class GatekeeperPingView(APIView):
    # Accept Sanctum token via custom authenticator; still allow unauthenticated requests to surface clearer error.
    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [AllowAny]

    def get(self, request):
        auth_header = request.headers.get("Authorization")
        if not auth_header or not auth_header.lower().startswith("bearer "):
            return Response({"detail": "Missing bearer token"}, status=status.HTTP_400_BAD_REQUEST)

        token = auth_header.split(" ", 1)[1].strip()
        try:
            data = laravel_get_data("staff-hub/gatekeeper/ping", token)
            return Response(data, status=status.HTTP_200_OK)
        except Exception as e:
            # Generic 403 since Laravel already enforced validity/role.
            return Response({"detail": str(e)}, status=status.HTTP_403_FORBIDDEN)
