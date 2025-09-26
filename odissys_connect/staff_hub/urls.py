from django.urls import path
from staff_hub.views.index import StaffHubPingProxyView, StaffHubOverviewProxyView
from staff_hub.views.participants import StaffHubParticipantsQuickListProxyView, StaffHubParticipantsFlagsProxyView
from staff_hub.views.safeguarding import StaffHubSafeguardingRecentProxyView, StaffHubSafeguardingShowProxyView
from staff_hub.views.interventions import StaffHubInterventionsSummaryProxyView
from staff_hub.views.reports import StaffHubReportsRecentProxyView, StaffHubReportsShowProxyView

urlpatterns = [
	path("ping/", StaffHubPingProxyView.as_view(), name="staff-hub-ping"),
	path("overview/", StaffHubOverviewProxyView.as_view(), name="staff-hub-overview"),
	# Use snake_case for URL kwarg to match view signature and conventions
	path('schools/<int:school_id>/participants/simple/', StaffHubParticipantsQuickListProxyView.as_view(), name='staff-hub-participants-quick-list'),
	path('schools/<int:school_id>/participants/flags/', StaffHubParticipantsFlagsProxyView.as_view(), name='staff-hub-participants-flags'),
	path('schools/<int:school_id>/safeguarding/recent/', StaffHubSafeguardingRecentProxyView.as_view(), name='staff-hub-safeguarding-recent'),
	path('safeguarding/disclosures/<int:id>/', StaffHubSafeguardingShowProxyView.as_view(), name='staff-hub-safeguarding-show'),
	path('schools/<int:school_id>/interventions/summary/', StaffHubInterventionsSummaryProxyView.as_view(), name='staff-hub-interventions-summary'),
	path('schools/<int:school_id>/reports/recent/', StaffHubReportsRecentProxyView.as_view(), name='staff-hub-reports-recent'),
	path('reports/<int:id>/', StaffHubReportsShowProxyView.as_view(), name='staff-hub-reports-show'),
]
