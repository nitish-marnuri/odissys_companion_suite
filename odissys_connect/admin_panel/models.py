from django.db import models
import secrets
from datetime import timedelta
from django.utils import timezone

class Role(models.Model):
    name = models.CharField(max_length=50, unique=True)
    display_name = models.CharField(max_length=100, default="Role")      
    permissions = models.JSONField(default=list) 

    def __str__(self):
        return self.display_name or self.name


class UserRequest(models.Model):
    STATUS_CHOICES = [
        ('PENDING', 'Pending'),
        ('APPROVED', 'Approved'),
        ('REJECTED', 'Rejected'),
        ('MORE_INFO', 'More Information Required'),
    ]

    email = models.EmailField()
    forename = models.CharField(max_length=50)
    surname = models.CharField(max_length=50)
    type = models.CharField(max_length=50)  
    school_id = models.PositiveIntegerField()  
    school_name = models.CharField(max_length=191, blank=True) 
    justification = models.TextField(blank=True)

    status = models.CharField(max_length=20, choices=STATUS_CHOICES, default='PENDING')
    created_at = models.DateTimeField(auto_now_add=True)
    updated_at = models.DateTimeField(auto_now=True)

    invite_token = models.CharField(max_length=128, blank=True, null=True, unique=True)
    invite_expires_at = models.DateTimeField(blank=True, null=True)

    def generate_invite_token(self, expiry_hours=96):
        self.invite_token = secrets.token_urlsafe(32)
        self.invite_expires_at = timezone.now() + timedelta(hours=expiry_hours)
        self.save()
        return self.invite_token
    
    def is_invite_valid(self, token):
        return (
            self.invite_token == token and
            self.invite_expires_at and 
            timezone.now() < self.invite_expires_at
        )

    def __str__(self):
        return f"{self.forename} {self.surname} - {self.school_name or self.school_id} ({self.status})"