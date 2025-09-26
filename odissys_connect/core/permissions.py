from rest_framework import permissions


class IsAdminUserProfile(permissions.BasePermission):
    """
    Allows access only to users with role 'admin' in their UserProfile.
    """

    def has_permission(self, request, view):
        try:
            return request.user.profile.role.name == "admin"
        except AttributeError:
            return False


