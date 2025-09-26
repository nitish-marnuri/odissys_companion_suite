from django.urls import path
from .views import ScwsAnalyticsStatsView

urlpatterns = [
    path("scws/stats/", ScwsAnalyticsStatsView.as_view(), name="scw-analytics-stats"),
]