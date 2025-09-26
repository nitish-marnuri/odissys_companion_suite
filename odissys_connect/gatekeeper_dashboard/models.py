from django.db import models
from django.contrib.auth import get_user_model

User = get_user_model()

class School(models.Model):
    """
    Represents an approved school in the system (distinct from onboarding request).
    """
    name = models.CharField(max_length=255)
    address = models.TextField(blank=True, null=True)
    postcode = models.CharField(max_length=20, blank=True, null=True)
    gatekeeper = models.ForeignKey(User, on_delete=models.CASCADE, related_name='gatekeeper_schools')

    created_at = models.DateTimeField(auto_now_add=True)
    updated_at = models.DateTimeField(auto_now=True)

    def __str__(self):
        return self.name


class TrustedStaff(models.Model):
    """
    Staff members associated with a school under the Gatekeeper's supervision.
    """
    user = models.OneToOneField(User, on_delete=models.CASCADE)
    school = models.ForeignKey(School, on_delete=models.CASCADE, related_name='trusted_staff')
    is_active = models.BooleanField(default=True)

    assigned_at = models.DateTimeField(auto_now_add=True)

    def __str__(self):
        return f"{self.user.first_name} {self.user.last_name} ({'Active' if self.is_active else 'Inactive'})"


class StaffAuditLog(models.Model):
    """
    Stores a basic audit trail of actions taken on staff members.
    """
    ACTION_CHOICES = [
        ('ADD', 'Added'),
        ('EDIT', 'Edited'),
        ('DEACTIVATE', 'Deactivated'),
        ('REACTIVATE', 'Reactivated'),
    ]

    staff = models.ForeignKey(TrustedStaff, on_delete=models.CASCADE)
    action = models.CharField(max_length=20, choices=ACTION_CHOICES)
    performed_by = models.ForeignKey(User, on_delete=models.SET_NULL, null=True)
    timestamp = models.DateTimeField(auto_now_add=True)
    notes = models.TextField(blank=True)

    def __str__(self):
        return f"{self.get_action_display()} by {self.performed_by} on {self.timestamp}"

