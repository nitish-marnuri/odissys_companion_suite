from django.urls import path
from .views import NotificationsListView, MarkNotificationReadView, SendNotificationAPIView, SendEmailAPIView
from .views import sse_events

urlpatterns = [
    path("list/", NotificationsListView.as_view(), name="notifications"),
    path("<int:pk>/mark-read/", MarkNotificationReadView.as_view(), name="mark-notification-read"),
    # API endpoint to send a notification
    path('send/', SendNotificationAPIView.as_view(), name='send_notification'),
    # New API endpoint to re-attempt sending an email for an existing notification
    path('send-email/', SendEmailAPIView.as_view(), name='send_email'),
        path("events/", sse_events, name="sse-permissions"),

]
