from django.urls import path
from . import views

urlpatterns = [
    # SCWS proxy endpoints
    path("scws/", views.ScwsQuestionnaireView.as_view(), name="scws-list"),
    path("scws/by-id/", views.ScwsQuestionnaireByIDView.as_view(), name="scws-by-id"),
    path("scws/stats/", views.ScwsCompletionStatsView.as_view(), name="scws-stats"),
    path("scws/school/<int:school_id>/completion-rate/",
         views.ScwsSchoolCompletionRateView.as_view(), name="scws-school-completion-rate"),

    # SDQ proxy endpoints
    path("sdq/", views.SdqQuestionnaireView.as_view(), name="sdq-list"),
    path("sdq/by-id/", views.SdqQuestionnaireByIDView.as_view(), name="sdq-by-id"),
    path("sdq/stats/", views.SdqCompletionStatsView.as_view(), name="sdq-stats"),
    path("sdq/school/<int:school_id>/completion-rate/",
         views.SdqSchoolCompletionRateView.as_view(), name="sdq-school-completion-rate"),

    # Resilience proxy endpoints
    path("resilience/", views.ResilienceQuestionnaireView.as_view(), name="resilience-list"),
    path("resilience/by-id/", views.ResilienceQuestionnaireByIDView.as_view(), name="resilience-by-id"),
    path("resilience/stats/", views.ResilienceCompletionStatsView.as_view(), name="resilience-stats"),
    path("resilience/school/<int:school_id>/completion-rate/",
         views.ResilienceSchoolCompletionRateView.as_view(), name="resilience-school-completion-rate"),

    # Participant Feedback proxy endpoints
    path("participant-feedback/", views.ParticipantFeedbackView.as_view(), name="participant-feedback-list"),
    path("participant-feedback/by-id/", views.ParticipantFeedbackByIDView.as_view(), name="participant-feedback-by-id"),
    path("participant-feedback/stats/", views.ParticipantFeedbackCompletionStatsView.as_view(),
         name="participant-feedback-stats"),
    path("participant-feedback/school/<int:school_id>/completion-rate/",
         views.ParticipantFeedbackSchoolCompletionRateView.as_view(),
         name="participant-feedback-school-completion-rate"),

    # SCW Django-native endpoints, not proxies!!!
    path("scw/questionnaires/", views.scw_all_questionnaires, name="scw-list"),
    path("scw/questionnaires/by-participant/", views.scw_questionnaires_by_participant, name="scw-by-participant"),
    path("scw/questionnaires/completed/", views.scw_completed_questionnaires, name="scw-completed"),
]
