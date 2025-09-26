from django.urls import path
from .views import SchoolOnboardingRequestCreateView, SchoolOnboardingRequestListView, ReviewSchoolOnboardingView, GetSchoolOnboardingRequestById, ParticipantUploadExcelView,SchoolListView, UpdateSchoolUserView, LaravelSchoolUsersView

urlpatterns = [
    path('onboarding/create/', SchoolOnboardingRequestCreateView.as_view(), name='school-onboarding-create'),
    path('onboarding/list/', SchoolOnboardingRequestListView.as_view(), name='school-onboarding-list'),
    path('onboarding/<int:pk>', GetSchoolOnboardingRequestById.as_view(), name='school-onboarding-by-id'),
    path('onboarding/<int:pk>/review/', ReviewSchoolOnboardingView.as_view(), name='school-onboarding-review'),
    path('participants/upload-excel/', ParticipantUploadExcelView.as_view(), name='participant-upload-excel'),
    path("", SchoolListView.as_view(), name="school-list"),
    path('school-users/update/', UpdateSchoolUserView.as_view(), name='school-user-update'),
    path("school-users/<int:school_id>/", LaravelSchoolUsersView.as_view(), name="laravel-school-users"),
]