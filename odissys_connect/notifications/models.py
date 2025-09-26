from django.db import models
from django.contrib.auth import get_user_model

User = get_user_model()


class Notification(models.Model):
    """
    Generic Notification model for the whole application.
    Stores in-app notifications and email diagnostics.
    """
    NOTIF_TYPES = [
        ("INFO", "Information"),
        ("SUCCESS", "Success"),
        ("WARNING", "Warning"),
        ("ERROR", "Error"),
    ]

    recipient = models.ForeignKey(User, on_delete=models.CASCADE, related_name="notifications")
    title = models.CharField(max_length=255)
    message = models.TextField()
    link = models.URLField(blank=True, null=True)
    type = models.CharField(max_length=20, choices=NOTIF_TYPES, default="INFO")
    category = models.CharField(max_length=100, blank=True, null=True)
    data = models.JSONField(blank=True, null=True)
    is_read = models.BooleanField(default=False)

    # Email delivery diagnostics
    email_sent = models.BooleanField(default=False)
    email_attempts = models.IntegerField(default=0)
    last_email_error = models.TextField(blank=True, null=True)

    # Email content traceability
    email_subject = models.CharField(max_length=255, blank=True, null=True)
    email_body_text = models.TextField(blank=True, null=True)
    email_body_html = models.TextField(blank=True, null=True)
    email_context = models.JSONField(blank=True, null=True)

    created_at = models.DateTimeField(auto_now_add=True)

    class Meta:
        ordering = ("-created_at",)

    def __str__(self):
        return f"Notification({self.recipient}, {self.title})"

    @classmethod
    def create_with_email(cls, **kwargs):
        """
        Helper to create a notification while persisting email-related fields.
        """
        email_fields = [
            "email_subject", "email_body_text", "email_body_html", "email_context"
        ]
        notif_kwargs = {field: kwargs.get(field) for field in email_fields}
        notif_kwargs.update({
            "recipient": kwargs["recipient"],
            "title": kwargs["title"],
            "message": kwargs["message"],
            "link": kwargs.get("link"),
            "type": kwargs.get("notif_type", "INFO"),
            "category": kwargs.get("category"),
            "data": kwargs.get("data")
        })
        return cls.objects.create(**notif_kwargs)
