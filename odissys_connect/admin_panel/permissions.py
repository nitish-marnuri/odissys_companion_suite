from rest_framework.permissions import BasePermission


class HasPermission(BasePermission):
    def has_permission(self, request, view):
        # Expect the view to define required_permission
        required_permission = getattr(view, 'required_permission', None)
        if not required_permission:
            return True  # No restriction if not specified
        return required_permission in (request.user.profile.role.permissions or [])