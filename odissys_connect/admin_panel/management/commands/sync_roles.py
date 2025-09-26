
from django.core.management.base import BaseCommand
from admin_panel.models import Role
from admin_panel.constants import LARAVEL_ROLES, CUSTOM_ROLES

class Command(BaseCommand):
    help = "Sync Laravel roles and custom roles into Django Role model"

    def handle(self, *args, **kwargs):
        roles = {**LARAVEL_ROLES, **CUSTOM_ROLES}
        for role_name, data in roles.items():
            role, created = Role.objects.get_or_create(name=role_name)
            role.display_name = data["display"]
            role.permissions = data["permissions"]
            role.save()
            self.stdout.write(self.style.SUCCESS(
                f"{'Created' if created else 'Updated'} role: {role_name}"
            ))