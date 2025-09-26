from django.urls import path

from gatekeeper_dashboard.views.ping_view import GatekeeperPingView  # added
from gatekeeper_dashboard.views.settings_view import GatekeeperSettingsView
from gatekeeper_dashboard.views.staff_view import (
    GatekeeperStaffListView,
    GatekeeperStaffAddView,
    GatekeeperStaffEditView,
    GatekeeperStaffToggleStatusView,
    GatekeeperStaffAuditLogView,
)

urlpatterns = [
    path("ping/", GatekeeperPingView.as_view(), name="gatekeeper-ping"),
    path("schools/<int:school_id>/settings/", GatekeeperSettingsView.as_view(), name="gatekeeper-settings"),

    # Staff management endpoints (proxied to Laravel)
    path("staff/", GatekeeperStaffListView.as_view(), name="gatekeeper-staff-list"),
    path("staff/add/", GatekeeperStaffAddView.as_view(), name="gatekeeper-staff-add"),
    path("staff/<int:user_id>/edit/", GatekeeperStaffEditView.as_view(), name="gatekeeper-staff-edit"),
    path("staff/<int:user_id>/toggle-status/", GatekeeperStaffToggleStatusView.as_view(), name="gatekeeper-staff-toggle-status"),
    path("staff/audit-log/", GatekeeperStaffAuditLogView.as_view(), name="gatekeeper-staff-audit-log"),
]