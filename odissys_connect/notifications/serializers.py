from rest_framework import serializers
from .models import Notification
from django.contrib.auth import get_user_model

User = get_user_model()


class NotificationSerializer(serializers.ModelSerializer):
    class Meta:
        model = Notification
        fields = "__all__"
        read_only_fields = (
            "id",
            "recipient",
            "created_at",
            "email_sent",
            "email_attempts",
            "last_email_error",
            # New read-only email fields for API visibility
            "email_subject",
            "email_body_text",
            "email_body_html",
            "email_context",
        )


# Serializer for send_notification service
class SendNotificationSerializer(serializers.Serializer):
    """
    Serializer to validate incoming data for the send_notification API endpoint.
    """
    recipient_id = serializers.PrimaryKeyRelatedField(
        required=False,
        queryset=User.objects.all(),
        label="Recipient ID",
        help_text="The ID of the user to receive the notification."
    )
    title = serializers.CharField(
        max_length=255,
        label="Notification Title",
        help_text="The title of the notification."
    )
    message = serializers.CharField(
        label="Notification Message",
        help_text="The full message content of the notification."
    )
    link = serializers.URLField(
        required=False,
        allow_null=True,
        help_text="Optional link to a relevant page."
    )
    notif_type = serializers.ChoiceField(
        choices=["INFO", "SUCCESS", "WARNING", "ERROR"],
        default="INFO",
        help_text="The type/severity of the notification."
    )
    category = serializers.CharField(
        max_length=50,
        required=False,
        allow_null=True,
        help_text="An optional category for the notification."
    )
    data = serializers.JSONField(
        required=False,
        allow_null=True,
        help_text="Optional JSON data for the notification."
    )
    send_email = serializers.BooleanField(
        required=False,
        default=True,
        help_text="Whether to send an email in addition to the in-app notification."
    )
    email_subject = serializers.CharField(
        max_length=255,
        required=False,
        allow_null=True,
        help_text="Custom email subject. Defaults to the notification title."
    )
    email_context = serializers.JSONField(
        required=False,
        allow_null=True,
        help_text="Optional context dictionary for email templating."
    )
    recipient_email = serializers.EmailField(
        required=False,
        label="Recipient Email",
        help_text="The email address of the user to receive the notification."
    )
    sender_email = serializers.EmailField(
        required=False,
        label="Sender Email",
        help_text="The email address of the sender. Defaults to the service email."
    )


# Serializer for the _send_email_for_notification helper function
class SendEmailSerializer(serializers.Serializer):
    """
    Serializer to validate data for the email-only sending endpoint.
    """
    notification_id = serializers.PrimaryKeyRelatedField(
        queryset=Notification.objects.all(),
        label="Notification ID",
        help_text="The ID of the notification to update."
    )
    subject = serializers.CharField(
        max_length=255,
        help_text="The subject of the email."
    )
    text_content = serializers.CharField(
        help_text="The plain text content of the email."
    )
    html_content = serializers.CharField(
        required=False,
        allow_null=True,
        help_text="Optional HTML content for the email."
    )
    recipient_email = serializers.EmailField(
        help_text="The email address of the recipient."
    )
    sender_email = serializers.EmailField(
        required=False,
        help_text="The email address of the sender."
    )
