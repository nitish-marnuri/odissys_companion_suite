from django.urls import path

from . import views
from .views import UserSignUpView
from .views import LoginView
from django.contrib.auth import views as auth_views
from .views import PasswordResetView, ForgotPasswordView
from .views import LaravelLoginProxyView, LaravelLogoutProxyView, LaravelForgotPasswordView, LaravelPasswordResetView, GetFullUserView, RoleListView, RoleUpdatePermissionsView,AllPermissionsView, GetUsersByRoleView, LaravelUsersView
from .views import MockModelMetricsView
from .views import LaravelRegisterProxyView
from .views import StaffHubPingProxyView


"""

This file defines the URL routes for your application.

URL routing works like Spring's controller mapping, it connects URL paths to specific view functions.



Essentially, you're saying this *`view`* will be mapped to this *`URL path`*. 

If this is a new Django app you've created, make sure it's URL 

You'll find an example for `/example_graph` below. 

"""

urlpatterns = [
    path("data_example/", views.data_example),
    path("sign-up/", UserSignUpView.as_view()),
    path("login/", LoginView.as_view(), name='token_obtain_pair'),

    # Password Forget / Reset
    path("forgot/", ForgotPasswordView.as_view()),
    path("password-reset/<uidb64>/<token>/", PasswordResetView.as_view()),

    # Predictive Model Mock
    path("model/metrics/", MockModelMetricsView.as_view(), name="mock_model_metrics"),

    path("laravel-login/", LaravelLoginProxyView.as_view(), name='laravel-login'),

    path("logout/", LaravelLogoutProxyView.as_view(), name='logout'),

    path("api/forgot-password-laravel/", LaravelForgotPasswordView.as_view(), name="forgot-password-laravel"),

    path("api/reset-password-laravel/", LaravelPasswordResetView.as_view(), name="reset-password-laravel"),

    path('user/', GetFullUserView.as_view(), name='get-full-user'),
    
    # New URL to get a list of users by role.
    path('users/', GetUsersByRoleView.as_view(), name='get-users-by-role'),

    path('laravel-register/', LaravelRegisterProxyView.as_view(), name='laravel-register'),

    path('roles/', RoleListView.as_view(), name='roles-list'),

    path('roles/<int:role_id>/permissions/', RoleUpdatePermissionsView.as_view(), name='roles-update-permissions'),

    path('permissions/', AllPermissionsView.as_view(), name='permissions-list'),
    path('users/all/', LaravelUsersView.as_view(), name='all-users-list'),
]

# Staff Hub capability ping (Django proxy → Laravel /api/staff-hub/ping)
urlpatterns += [
    path('staff-hub/ping/', StaffHubPingProxyView.as_view(), name='staff-hub-ping'),
]