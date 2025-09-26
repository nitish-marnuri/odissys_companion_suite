
from core.constants.permissions import ALL_PERMISSIONS

LARAVEL_ROLES = {
    "admin": {"display_name": "Administrator", "permissions": ALL_PERMISSIONS},
    "practitioner": {"display_name": "Practitioner", "permissions": []},
    "staff": {"display_name": "Staff", "permissions": []},
}


CUSTOM_ROLES = {
    "trusted_staff": {"display_name": "Trusted Staff", "permissions": []},
    "gatekeeper": {"display_name": "Gatekeeper", "permissions": []},
}