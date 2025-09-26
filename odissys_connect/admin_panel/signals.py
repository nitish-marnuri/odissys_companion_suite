from django.db.models.signals import post_migrate
from django.dispatch import receiver
from admin_panel.models import Role
from admin_panel.constants import LARAVEL_ROLES, CUSTOM_ROLES

@receiver(post_migrate)
def create_default_roles(sender, **kwargs):
    if sender.name == "admin_panel":  
        roles = {**LARAVEL_ROLES, **CUSTOM_ROLES}

        for role_name, data in roles.items():
            role, created = Role.objects.get_or_create(name=role_name)
            role.display_name = data["display_name"]  # updated key
            role.permissions = data["permissions"]
            role.save()