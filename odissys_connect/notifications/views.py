from rest_framework import generics, permissions, status
from rest_framework.response import Response
from rest_framework.views import APIView
from django.contrib.auth import get_user_model
from .models import Notification
from .serializers import (
    NotificationSerializer,
    SendNotificationSerializer,
    SendEmailSerializer
)
from core.auth import LaravelSanctumAuthentication
from django.conf import settings
from .services import NotificationService
from django.http import StreamingHttpResponse
from django.db.models.signals import post_save
from django.dispatch import receiver
from admin_panel.models import Role
import json
import time
import queue

User = get_user_model()


class NotificationsListView(generics.ListAPIView):
    serializer_class = NotificationSerializer
    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [permissions.IsAuthenticated]

    def get_queryset(self):
        return Notification.objects.filter(
            recipient=self.request.user
        ).order_by('-created_at')


class MarkNotificationReadView(APIView):
    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [permissions.IsAuthenticated]

    def post(self, request, pk):
        try:
            notif = Notification.objects.get(pk=pk, recipient=request.user)
        except Notification.DoesNotExist:
            return Response({"error": "Notification not found."},
                            status=status.HTTP_404_NOT_FOUND)
        notif.is_read = True
        notif.save(update_fields=["is_read"])
        return Response({"status": "ok"})


class SendNotificationAPIView(APIView):
    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [permissions.IsAuthenticated]

    def post(self, request, *args, **kwargs):
        serializer = SendNotificationSerializer(data=request.data)
        serializer.is_valid(raise_exception=True)

        try:
            service = NotificationService(sender_email=serializer.validated_data.get(
                "sender_email", settings.DEFAULT_FROM_EMAIL
            ))
            notification = service.send_notification(**serializer.validated_data)

            response_data = NotificationSerializer(notification).data
            if "id" in response_data:
                response_data["notification_id"] = response_data.pop("id")

            return Response(response_data, status=status.HTTP_201_CREATED)

        except ValueError as e:
            return Response({"error": str(e)}, status=status.HTTP_400_BAD_REQUEST)
        except Exception as e:
            return Response({"error": f"Internal error: {str(e)}"},
                            status=status.HTTP_500_INTERNAL_SERVER_ERROR)


# class SendEmailAPIView(APIView):
#     authentication_classes = [LaravelSanctumAuthentication]
#     permission_classes = [permissions.IsAuthenticated]

#     def post(self, request, *args, **kwargs):
#         serializer = SendEmailSerializer(data=request.data)
#         serializer.is_valid(raise_exception=True)

#         try:
#             service = NotificationService(sender_email=serializer.validated_data.get(
#                 "sender_email", settings.DEFAULT_FROM_EMAIL
#             ))
#             notification = service.send_email_for_notification(**serializer.validated_data)

#             response_data = NotificationSerializer(notification).data
#             if "id" in response_data:
#                 response_data["notification_id"] = response_data.pop("id")

#             return Response(response_data, status=status.HTTP_200_OK)

#         except Notification.DoesNotExist:
#             return Response({"error": "Notification not found."},
#                             status=status.HTTP_404_NOT_FOUND)
#         except Exception as e:
#             return Response({"error": f"Failed to send email: {str(e)}"},
#                             status=status.HTTP_500_INTERNAL_SERVER_ERROR)

class SendEmailAPIView(APIView):
    """
    API endpoint to trigger sending an email for an existing Notification.
    """

    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [permissions.IsAuthenticated]


    def post(self, request, *args, **kwargs):
        data = request.data
        required_fields = ["notification_id", "subject", "text_content", "recipient_email"]

        # Validate required fields
        for field in required_fields:
            if field not in data:
                return Response(
                    {"error": f"Missing required field: {field}"},
                    status=status.HTTP_400_BAD_REQUEST,
                )

        service = NotificationService()
        try:
            notification = service.send_email_for_notification(
                notification_id=data["notification_id"],
                subject=data["subject"],
                text_content=data["text_content"],
                html_content=data.get("html_content"),
                recipient_email=data["recipient_email"],
            )
            return Response(
                {
                    "message": "Email sent (or attempted) successfully",
                    "notification_id": notification.id,
                    "email_sent": notification.email_sent,
                    "email_attempts": notification.email_attempts,
                    "last_email_error": notification.last_email_error,
                },
                status=status.HTTP_200_OK,
            )
        except Exception as e:
            return Response(
                {"error": f"Failed to send email: {str(e)}"},
                status=status.HTTP_500_INTERNAL_SERVER_ERROR,
            )
        

clients = []

def event_stream():
    q = queue.Queue()
    clients.append(q)
    try:
        
        while True:
            event = q.get()  
            yield f"{event}\n\n"
    except GeneratorExit:
        clients.remove(q)

def sse_events(request):
    """
    SSE endpoint to stream permission updates.
    """
    response = StreamingHttpResponse(event_stream(), content_type="text/event-stream")
    response["Cache-Control"] = "no-cache"
    return response


# Signal that triggers when a Role is changed
@receiver(post_save, sender=Role)
def notify_role_change(sender, instance, **kwargs):
    message = {
        "event": "permission-update",
        "role": instance.name,
        "display_name": instance.display_name,
        "permissions": instance.permissions,
    }
    payload = f"event: permission-update\ndata: {json.dumps(message)}"
    print("Sending SSE update:", payload)

    
    for q in clients:
        q.put(payload)
