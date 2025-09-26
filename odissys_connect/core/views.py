from django.contrib import messages
import pandas as pd
import plotly.express as px
from django.shortcuts import render
from django.http import HttpResponse
from django.views.generic import CreateView, TemplateView, FormView
from core.serializers import ForgotPasswordSerializer, PasswordResetSerializer

# For use in the login form - authentication.
# If these imports aren't working, try 'pip install djangorestframework djangorestframework-simplejwt'. I've added both to requirements.txt.
from rest_framework_simplejwt.views import TokenObtainPairView
from rest_framework_simplejwt.serializers import TokenObtainPairSerializer

from core.forms import SignUpForm
from config.settings import DEFAULT_FROM_EMAIL

# AJAX Password Reset.
from django.contrib.auth.models import User
from django.core.mail import send_mail
from django.utils.http import urlsafe_base64_encode
from django.utils.encoding import force_bytes
from rest_framework.views import APIView
from rest_framework.response import Response
from rest_framework import status, permissions
from django.contrib.auth.tokens import default_token_generator
from django.utils.http import urlsafe_base64_decode
from django.contrib.auth.password_validation import validate_password
from django.core.exceptions import ValidationError
from core.laravel_api import (
    laravel_get_full_user,
    laravel_login,
    logout_user_from_laravel,
    laravel_forgot_password,
    laravel_reset_password,
    laravel_register,
    laravel_get_users_by_role,
    laravel_get_all_users,
    laravel_get_data,
    laravel_get_user,
)

from rest_framework.authentication import BaseAuthentication
from rest_framework.permissions import AllowAny
from admin_panel.models import Role
from admin_panel.serializers import RoleSerializer

from core.constants.permissions import ALL_PERMISSIONS
from rest_framework.permissions import IsAuthenticated
from core.permissions import IsAdminUserProfile
from admin_panel.constants import LARAVEL_ROLES
from core.auth import LaravelSanctumAuthentication

"""
    This example illustrates the massive benefit of using a Python based backend with data analysis components.
    
    Data analysis using libraries such as pandas can be executed at runtime, then passed into a template.
    
    This example uses Odissys real questionnaire data. 
    
    In the function below, within the `try:` statement:
    
    1. We `read_csv` file using `pandas`
    2. Grabs the first row, and the required column names.
    3. Plotly creates the bar graph image
    4. Converts the image into HTML and inside the parentheses, loads it's JavaScript library from a CDN (Content Delivery Network) to benefit web-page faster loading. 
    5. It's then rendered to the 'dashboard.html' templated (located in ./templates/) for client-side viewing. 
        
    Server-side data processing can be seamlessly integrated with web templates for real-time data visualisation.
    
    If we have some really simple data to analyse, then visualise, it all can be executed inside one simple function.

    Everything is executed at one time, and one place, all inside one format. 
"""


def data_example(request):
    try:
        df = pd.read_csv('odissys_csv_data/scws_questionnaires.csv')
        first_row = df.loc[0, ['answer_1', 'answer_2', 'answer_3']]
        fig = px.bar(x=first_row.index, y=first_row.values)
        chart_html = fig.to_html(include_plotlyjs='cdn')
        return render(request, 'common/dashboard.html', {'chart': chart_html})
    except Exception as e:
        return HttpResponse(f"Error: {str(e)}", status=500)

class UserSignUpView(FormView):
    template_name = "common/sign_up.html"
    form_class = SignUpForm

    def form_valid(self, form):
        form.save()
        messages.success(self.request, 'Account has been created successfully!')

        return render(self.request, self.template_name, {
            'form': SignUpForm(),
            'success': True
        })



class CustomTokenObtainPairSerializer(TokenObtainPairSerializer):
    @classmethod
    def get_token(cls, user):
        token = super().get_token(user)
        # Add custom claims if needed
        token['email'] = user.email
        return token

class LoginView(TokenObtainPairView):
    serializer_class = CustomTokenObtainPairSerializer

# AJAX Password Reset view.
class ForgotPasswordView(APIView):
    serializer_class = ForgotPasswordSerializer

    def post(self, request):
        serializer = self.serializer_class(data=request.data)
        serializer.is_valid(raise_exception=True)
        email = serializer.validated_data['email']
        user = User.objects.filter(email=email).first()
        if user:
            uid = urlsafe_base64_encode(force_bytes(user.pk))
            token = default_token_generator.make_token(user)
            reset_link = f"http://localhost:5173/auth/reset-password/{uid}/{token}/"
            send_mail(
                subject="Password Reset",
                message=f"Click here to reset your password: {reset_link}",
                from_email=DEFAULT_FROM_EMAIL,
                recipient_list=[email],
            )
        return Response({"message": "If the email exists, a reset link has been sent."})


class PasswordResetView(APIView):
    serializer_class = PasswordResetSerializer

    def post(self, request, uidb64, token):
        serializer = self.serializer_class(data=request.data)
        serializer.is_valid(raise_exception=True)

        try:
            uid = urlsafe_base64_decode(uidb64).decode()
            user = User.objects.get(pk=uid)
        except (User.DoesNotExist, ValueError, TypeError):
            return Response({"error": "Invalid link"}, status=400)

        if not default_token_generator.check_token(user, token):
            return Response({"error": "Invalid or expired token"}, status=400)

        new_password = serializer.validated_data['new_password']
        try:
            validate_password(new_password, user)
        except ValidationError as e:
            return Response({"error": e.messages}, status=400)

        user.set_password(new_password)
        user.save()
        return Response({"message": "Password has been reset successfully."})


class MockModelMetricsView(APIView):
    # Only logged in gatekeepers and admins can see this view.
    permission_classes = [IsAuthenticated]

    def get(self, request):
        # Simulated metrics — replace later with real model output
        data = {
            "coverage": 82.5,  # % of students with complete questionnaire data
            "accuracy": 74.3,  # mock predictive accuracy
            "alerts": {
                "total": 27,
                "behaviour": 12,
                "wellbeing": 10,
                "attendance": 5
            },
            "last_updated": "2025-07-30T10:00:00Z"
        }
        return Response(data)  # Django Rest framework response auto generated JSON

class LaravelLoginProxyView(APIView):
    authentication_classes = []
    permission_classes = [AllowAny]

    def post(self, request):
        email = request.data.get("email")
        password = request.data.get("password")

        try:
            laravel_auth_data = laravel_login(email, password)
         
           
            return Response(laravel_auth_data, status=200)
        except Exception as e:
            return Response({"error": str(e)}, status=401)
        
class LaravelLogoutProxyView(APIView):
    authentication_classes = []  
    permission_classes = [AllowAny]  
    def post(self, request):
        token = request.auth
        success = logout_user_from_laravel(token)
        if success:
           
            return Response({"message" : "Logged out successfully"}, status=200)
        return Response({"error": "Logout failed"}, status=400)
    

class LaravelForgotPasswordView(APIView):
    authentication_classes = []
    permission_classes = [AllowAny]

    def post(self, request):
        email = request.data.get("email")
        if not email:
            return Response({"error": "Email is required"}, status=400)
        try:
            data = laravel_forgot_password(email)
            return Response(data, status=200)
        except Exception as e:
            return Response({"error": str(e)}, status=400)


class LaravelPasswordResetView(APIView):
    authentication_classes = []
    permission_classes = [AllowAny]

    def post(self, request):
        email = request.data.get("email")
        token = request.data.get("token")
        password = request.data.get("password")
        password_confirmation = request.data.get("password_confirmation")

        if not all([email, token, password, password_confirmation]):
            return Response({"error": "All fields are required"}, status=400)

        try:
            data = laravel_reset_password(email, token, password, password_confirmation)
            return Response(data, status=200)
        except Exception as e:
            return Response({"error": str(e)}, status=400)
        


class GetFullUserView(APIView):
    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [permissions.IsAuthenticated]
    def get(self, request):
        auth_header = request.headers.get("Authorization")
        if not auth_header or not auth_header.startswith("Bearer "):
            return Response({"detail": "Authorization header missing or malformed"}, status=status.HTTP_401_UNAUTHORIZED)

        token = auth_header.split(" ")[1]

        try:
            laravel_user_data = laravel_get_full_user(token)

            laravel_id = laravel_user_data.get("id")
            if not laravel_id:
                return Response({"error": "Laravel user ID missing"}, status=status.HTTP_500_INTERNAL_SERVER_ERROR)

            
            try:
                user_profile = request.user.profile  
                role_obj = user_profile.role
                laravel_user_data["role"] = role_obj.name if role_obj else None
                laravel_user_data["permissions"] = role_obj.permissions if role_obj else []

            except AttributeError:
            
                laravel_user_data["role"] = None
                laravel_user_data["permissions"] = []

            return Response(laravel_user_data)


        except Exception as e:
            msg = str(e)
            if "invalid or expired" in msg:
                return Response({"error": msg}, status=status.HTTP_401_UNAUTHORIZED)
            else:
                return Response({"error": msg}, status=status.HTTP_500_INTERNAL_SERVER_ERROR)
            
class LaravelRegisterProxyView(APIView):
    authentication_classes = []  
    permission_classes = [permissions.AllowAny]

    def post(self, request):
       
        
        forename = request.data.get("forename")
        surname = request.data.get("surname")
        email = request.data.get("email")
        user_type = "admin"
        password = request.data.get("password")
        password_confirmation = request.data.get("password_confirmation")

        
        missing_fields = [
            field for field in [ "forename", "surname", "email", "password", "password_confirmation"]
            if not request.data.get(field)
        ]
        if missing_fields:
            return Response(
                {"error": f"Missing required fields: {', '.join(missing_fields)}"},
                status=status.HTTP_400_BAD_REQUEST
            )

        
        try:
            laravel_response = laravel_register(
                
                forename=forename,
                surname=surname,
                email=email,
                user_type=user_type,
                password=password,
                password_confirmation=password_confirmation
            )
            return Response(laravel_response, status=status.HTTP_201_CREATED)
        except Exception as e:
           
            return Response(
                {"error": f"Registration failed: {str(e)}"},
                status=status.HTTP_400_BAD_REQUEST
            )
        


class RoleListView(APIView):
    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [permissions.IsAuthenticated, IsAdminUserProfile]  



    def get(self, request):
        role_id = request.query_params.get('id')
        try:
            if role_id:
                role = Role.objects.get(id=role_id)
                serializer = RoleSerializer(role)
                return Response(serializer.data)
            else:
                roles = Role.objects.all()
                serializer = RoleSerializer(roles, many=True)
                return Response(serializer.data)
        except Role.DoesNotExist:
            return Response({"error": "Role not found"}, status=status.HTTP_404_NOT_FOUND)
        except Exception as e:
            return Response({"error": str(e)}, status=status.HTTP_500_INTERNAL_SERVER_ERROR)


class RoleUpdatePermissionsView(APIView):
    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [permissions.IsAuthenticated, IsAdminUserProfile]  

    def post(self, request, role_id):
        try:
            role = Role.objects.get(id=role_id)
            permissions = request.data.get('updatedPermissions', [])
            role.permissions = permissions
            role.save()
            serializer = RoleSerializer(role)
            return Response(serializer.data)
        except Role.DoesNotExist:
            return Response({"error": "Role not found"}, status=status.HTTP_404_NOT_FOUND)
        except Exception as e:
            return Response({"error": str(e)}, status=status.HTTP_400_BAD_REQUEST)


class AllPermissionsView(APIView):
    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [permissions.IsAuthenticated, IsAdminUserProfile]  

    def get(self, request):
        try:
            return Response({"permissions": ALL_PERMISSIONS})
        except Exception as e:
            return Response({"error": str(e)}, status=status.HTTP_500_INTERNAL_SERVER_ERROR)
        
class LaravelUsersView(APIView):
    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [permissions.IsAuthenticated]
    def get(self, request):
        token = request.headers.get("Authorization", "").replace("Bearer ", "")
        try:
            users = laravel_get_all_users(token or None)
            return Response(users, status=status.HTTP_200_OK)
        except Exception as e:
            return Response({"error": str(e)}, status=status.HTTP_500_INTERNAL_SERVER_ERROR)

# The new proxy view to fetch a list of users by role from the Laravel API.
class GetUsersByRoleView(APIView):
    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [permissions.IsAuthenticated, IsAdminUserProfile]

    def get(self, request):
        # Extract the token
        auth_header = request.headers.get("Authorization")
        if not auth_header or not auth_header.startswith("Bearer "):
            return Response(
                {"detail": "Authorization header missing or malformed"},
                status=status.HTTP_401_UNAUTHORIZED,
            )
        token = auth_header.split(" ")[1]

        try:
            # Fetch users from Laravel for each role
            all_users = []
            for role in ["admin", "practitioner", "staff"]:
                data = laravel_get_users_by_role(role, token)

                # Handle both list and dict (paginated) responses
                if isinstance(data, dict) and "results" in data:
                    all_users.extend(data["results"])
                elif isinstance(data, list):
                    all_users.extend(data)

            # Optional: apply frontend filters here
            search_term = request.query_params.get("name")
            if search_term:
                all_users = [
                    u
                    for u in all_users
                    if search_term.lower() in u.get("name", "").lower()
                ]

            # Add pagination (limit & offset) if provided
            limit = request.query_params.get("limit")
            offset = request.query_params.get("offset", 0)
            try:
                limit = int(limit) if limit else None
                offset = int(offset)
            except ValueError:
                return Response(
                    {"error": "Invalid pagination params"},
                    status=status.HTTP_400_BAD_REQUEST,
                )

            paginated_users = (
                all_users[offset : offset + limit] if limit else all_users[offset:]
            )

            return Response(
                {"results": paginated_users, "count": len(all_users)},
                status=status.HTTP_200_OK,
            )

        except Exception as e:
            return Response(
                {"error": str(e)}, status=status.HTTP_500_INTERNAL_SERVER_ERROR
            )


class StaffHubPingProxyView(APIView):
    """
    Proxy endpoint for Staff Hub capability ping.
    Accepts a Laravel Sanctum Bearer token and forwards to Laravel /api/staff-hub/ping.
    """
    # Do not authenticate into Django for this proxy; we only need to forward the Laravel token.
    authentication_classes = []
    permission_classes = [AllowAny]

    def get(self, request):
        auth_header = request.headers.get("Authorization")
        if not auth_header or not auth_header.lower().startswith("bearer "):
            return Response({"detail": "Missing bearer token"}, status=status.HTTP_400_BAD_REQUEST)

        token = auth_header.split(" ", 1)[1].strip()
        try:
            # Allow-list: Staff users only for the Staff Hub outer shell.
            try:
                user = laravel_get_user(token)
                user_type = (user.get("type") or user.get("user_type") or user.get("role") or "").lower()
                is_staff = user_type == "staff"
            except Exception as user_err:
                msg = str(user_err)
                if "invalid" in msg.lower() or "expired" in msg.lower():
                    return Response({"detail": msg}, status=status.HTTP_401_UNAUTHORIZED)
                # If other error, treat as not staff (will 403 with limited context)
                user_type = ""
                is_staff = False

            # Probe GK to enrich denial payloads only; GK does not grant Staff Hub access
            is_gatekeeper = False
            try:
                _ = laravel_get_data("staff-hub/gatekeeper/ping", token)
                is_gatekeeper = True
            except Exception:
                is_gatekeeper = False

            if not is_staff:
                return Response(
                    {
                        "detail": "Staff Hub is available to staff only",
                        "user_type": user_type,
                        "is_admin": user_type == "admin",
                        "is_staff": is_staff,
                        "is_gatekeeper": is_gatekeeper,
                    },
                    status=status.HTTP_403_FORBIDDEN,
                )

            data = laravel_get_data("staff-hub/ping", token)
            return Response(data, status=status.HTTP_200_OK)
        except Exception as e:
            msg = str(e)
            # Map likely auth errors to 401, otherwise 400/403 as generic failure.
            if "invalid" in msg.lower() or "expired" in msg.lower():
                return Response({"detail": msg}, status=status.HTTP_401_UNAUTHORIZED)
            return Response({"detail": msg}, status=status.HTTP_400_BAD_REQUEST)
