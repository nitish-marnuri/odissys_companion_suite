from rest_framework.permissions import BasePermission

class IsGatekeeper(BasePermission):
    """Allows access only to users whose proxied Laravel role resolves exactly to 'gatekeeper'.

    NOTE: To re-allow admins that also need access, adjust to: `role in ("gatekeeper", "admin")`.
    """

    def has_permission(self, request, view):
        user = getattr(request, 'user', None)
        role = getattr(user, 'role', None)
        return bool(user and getattr(user, 'is_authenticated', False) and role == "gatekeeper")
