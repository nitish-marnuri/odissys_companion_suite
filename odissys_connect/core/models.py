from django.db import models
from model_utils.models import TimeStampedModel
from django.conf import settings
from django.contrib.postgres.fields import ArrayField
from admin_panel.models import Role


# Create your models here.

# For use with the gatekeeper_dashboard. See gatekeeper_dashboard/permissions.py.
ROLE_CHOICES = [
    ('gatekeeper', 'Gatekeeper'),
    ('trusted_staff', 'Trusted Staff'),
    ('admin', 'Admin'),
]

class User(TimeStampedModel):
    """

    A class inside a models.py file represents a table in your database.

    Each attribute in the class becomes a column in that table.

    """

    first_name = models.CharField(max_length=100)
    last_name = models.CharField(max_length=100)
    email = models.EmailField()
    active = models.BooleanField(default=True)

    role = models.CharField(
        # Added this to help distinguish users going forward.
        max_length=20,
        choices=ROLE_CHOICES,
        default='trusted_staff',
        help_text="Used for role-based access control."
    )

class UserProfile(models.Model):
    user = models.OneToOneField(
        settings.AUTH_USER_MODEL,
        on_delete=models.CASCADE,
        related_name='profile'
    )
    laravel_id = models.CharField(max_length=50, unique=True, null=True, blank=True)
    role = models.ForeignKey(Role, on_delete=models.SET_NULL, null=True, blank=True)


    def __str__(self):
        return f"{self.user.username} ({self.laravel_id})"
    
    def has_permission(self, perm_name):
        if self.role and perm_name in self.role.permissions:
            return True
        return False


class UserSchoolRole(models.Model):
    profile = models.ForeignKey(UserProfile, on_delete=models.CASCADE, related_name='school_roles')
    school_id = models.PositiveIntegerField()
    school_name = models.CharField(max_length=255)
    is_gatekeeper = models.BooleanField(default=False)
    is_dsl = models.BooleanField(default=False)

    class Meta:
        unique_together = ('profile', 'school_id')

    def __str__(self):
        return f"{self.school_name} - Gatekeeper: {self.is_gatekeeper}, DSL: {self.is_dsl}"

