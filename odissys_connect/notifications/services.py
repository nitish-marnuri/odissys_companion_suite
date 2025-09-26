from django.core.mail import EmailMultiAlternatives
from django.conf import settings
from django.contrib.auth import get_user_model
from .models import Notification
import time

User = get_user_model()


class NotificationService:
    MAX_EMAIL_RETRIES = 3

    def __init__(self, sender_email=None):
        self.sender_email = sender_email or settings.DEFAULT_FROM_EMAIL

    def send_notification(self, **kwargs):
        """
        Creates a Notification and optionally sends an email.
        Expected kwargs include:
            recipient_email or recipient (User object)
            title, message, link, notif_type, category, data,
            send_email, email_subject, email_context
        """
        # Resolve recipient
        recipient = kwargs.get("recipient")
        if not recipient and "recipient_email" in kwargs:
            recipient = User.objects.filter(email=kwargs["recipient_email"]).first()
            if not recipient:
                raise ValueError("Recipient with the given email does not exist.")

        # Create notification record
        notification = Notification.create_with_email(
            recipient=recipient,
            title=kwargs["title"],
            message=kwargs["message"],
            link=kwargs.get("link"),
            notif_type=kwargs.get("notif_type", "INFO"),
            category=kwargs.get("category"),
            data=kwargs.get("data"),
            email_subject=kwargs.get("email_subject"),
            email_body_text=kwargs.get("email_body_text"),
            email_body_html=kwargs.get("email_body_html"),
            email_context=kwargs.get("email_context"),
        )

        # Optionally send email
        if kwargs.get("send_email", True):
            self.send_email_for_notification(
                notification_id=notification.id,
                subject=kwargs.get("email_subject") or kwargs["title"],
                text_content=kwargs["message"],
                html_content=kwargs.get("email_body_html"),
                recipient_email=kwargs.get("recipient_email") or recipient.email
            )

        return notification

    def send_email_for_notification(self, notification_id, subject, text_content,
                                     html_content, recipient_email):
        """
        Sends an email for an existing notification and updates diagnostics.
        Retries sending up to MAX_EMAIL_RETRIES.
        """
        try:
            notification = Notification.objects.get(pk=notification_id)
        except Notification.DoesNotExist:
            raise

        success = False
        last_error = None

        for attempt in range(1, self.MAX_EMAIL_RETRIES + 1):
            try:
                msg = EmailMultiAlternatives(subject, text_content, [recipient_email])
                if html_content:
                    msg.attach_alternative(html_content, "text/html")
                msg.send()

                notification.email_sent = True
                success = True
                break
            except Exception as e:
                last_error = str(e)
                time.sleep(2 ** attempt)

        notification.email_attempts += self.MAX_EMAIL_RETRIES
        notification.last_email_error = last_error
        notification.save(update_fields=["email_sent", "email_attempts", "last_email_error"])
        return notification
