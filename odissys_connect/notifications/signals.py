from django.db.models.signals import pre_save, post_save
from django.dispatch import receiver
from django.conf import settings
from django.contrib.auth import get_user_model

from school.models import SchoolOnboardingRequest
from .services import NotificationService # Import the class

User = get_user_model()

# Cache old status before save
@receiver(pre_save, sender=SchoolOnboardingRequest)
def _cache_old_status(sender, instance, **kwargs):
    try:
        old = sender.objects.get(pk=instance.pk)
        instance._old_status = old.status
    except sender.DoesNotExist:
        instance._old_status = None


@receiver(post_save, sender=SchoolOnboardingRequest)
def onboarding_status_change_handler(sender, instance, created, **kwargs):
    """
    Trigger notification + email when SchoolOnboardingRequest status changes
    to APPROVED or REJECTED.
    """
    old_status = getattr(instance, "_old_status", None)
    new_status = instance.status

    # Ignore on create or no status change
    if created or old_status == new_status:
        return

    try:
        recipient_user = User.objects.get(pk=instance.submitted_by_id)
    except User.DoesNotExist:
        # Optionally log missing user here
        print(f"User with ID {instance.submitted_by_id} does not exist. Notification cannot be sent.")
        return

    # Create an instance of the NotificationService
    service = NotificationService()

    if new_status == "APPROVED":
        title = "School Onboarding Approved"
        message = f"Your school '{instance.name}' has been approved."

        service.send_notification(
            recipient=recipient_user,
            title=title,
            message=message,
            notif_type="SUCCESS",
            category="School Onboarding",
            data={"onboarding_request_id": instance.pk},
            send_email=True,
            email_subject="Your School Onboarding Request Was Approved",
            email_context={"school_name": instance.name},
        )

    elif new_status == "REJECTED":
        title = "School Onboarding Rejected"
        reason = instance.comments or "No reason provided."
        message = f"Your school '{instance.name}' has been rejected. Reason: {reason}"

        service.send_notification(
            recipient=recipient_user,
            title=title,
            message=message,
            notif_type="ERROR",
            category="School Onboarding",
            data={"onboarding_request_id": instance.pk, "reason": reason},
            send_email=True,
            email_subject="Your School Onboarding Request Was Rejected",
            email_context={"school_name": instance.name, "reason": reason},
        )
