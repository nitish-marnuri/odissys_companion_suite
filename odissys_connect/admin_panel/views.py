from django.shortcuts import render
from rest_framework.response import Response
from rest_framework.decorators import action
from rest_framework import status
from .models import Role
from .serializers import RoleSerializer
from rest_framework import viewsets
from admin_panel.constants import LARAVEL_ROLES
from .permissions import HasPermission
from core.permissions import IsAdminUserProfile
from rest_framework import permissions
from core.auth import LaravelSanctumAuthentication
from .models import UserRequest
from .serializers import UserRequestSerializer
from django.conf import settings
from django.utils import timezone
from django.core.mail import send_mail
import requests
from rest_framework.permissions import AllowAny, IsAuthenticated
from rest_framework import filters
from rest_framework.pagination import LimitOffsetPagination


PROTECTED_ROLES = list(LARAVEL_ROLES.keys())

class UserRequestPagination(LimitOffsetPagination):
    default_limit = 10
    max_limit = 100
class RoleViewSet(viewsets.ModelViewSet):
    queryset = Role.objects.all()
    serializer_class = RoleSerializer
    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes=[permissions.IsAuthenticated, HasPermission, IsAdminUserProfile]
    required_permission = "can_edit_roles"

    def destroy(self, request, *args, **kwargs):
        instance = self.get_object()
        if instance.name in PROTECTED_ROLES:
            return Response(
                {"error": f"Cannot delete protected role '{instance.name}'."},
                    status=status.HTTP_400_BAD_REQUEST
                )
        self.perform_destroy(instance)
        return Response(status=status.HTTP_204_NO_CONTENT)
    
    def update(self, request, *args, **kwargs):
        instance = self.get_object()
        if instance.name in PROTECTED_ROLES:
            return Response(
                {"error": f"Cannot change details of protected role '{instance.name}'."},
                 status=status.HTTP_400_BAD_REQUEST
            )
        return super().update(request, *args, **kwargs)



class UserRequestViewSet(viewsets.ModelViewSet):
    queryset = UserRequest.objects.all()
    serializer_class = UserRequestSerializer
    authentication_classes = [LaravelSanctumAuthentication]
    pagination_class = UserRequestPagination

    filter_backends = [filters.SearchFilter, filters.OrderingFilter]
    search_fields = ['forename', 'surname', 'email']
    ordering_fields = ['created_at']


    def get_permissions(self):
        if self.action in ['create', 'complete_registration']:
            return [AllowAny()]
        elif self.action == 'approve_request':
            self.required_permission = "approve_user_request"
            return [IsAuthenticated(), HasPermission()]
        elif self.action == 'resend_invite':
            self.required_permission = "resend_invite"
            return [IsAuthenticated(), HasPermission()]
        else:
            return [IsAuthenticated()]
    
    def get_queryset(self):
        queryset = super().get_queryset()

        status_param = self.request.query_params.get('status')
        if status_param:
            queryset = queryset.filter(status=status_param)

        school_param = self.request.query_params.get('school')
        if school_param:
            queryset = queryset.filter(school_id=school_param)

        date_from = self.request.query_params.get('date_from')
        date_to = self.request.query_params.get('date_to')
        if date_from and date_to:
            queryset = queryset.filter(created_at__date__range=[date_from, date_to])

        return queryset

    def get_authenticators(self):
        action = getattr(self, "action", None)
        if action in ['create', 'complete_registration']:
            return []  # No authentication required for creating a signup request
        return super().get_authenticators()

    def create(self, request, *args, **kwargs):

        school_id = request.data.get('school_id')
        school_name = ''

        if school_id:
            try:
                response = requests.get(
                    f"{settings.LARAVEL_BASE_URL}/api/schools/{school_id}",
                   
                )
                print(f"Status: {response.status_code}, Data: {response.json()}")
                if response.status_code == 200:
                    school_name = response.json().get('name', '')
                else:
                    return Response(
                        {"error": "Failed to fetch school name from Laravel."},
                        status=response.status_code
                    )
            except requests.RequestException as e:
                return Response({"error": f"Laravel API error: {str(e)}"}, status=500)

        data = request.data.copy()
        data['school_name'] = school_name

        serializer = self.get_serializer(data=data)
        serializer.is_valid(raise_exception=True)
        self.perform_create(serializer)


        return Response(serializer.data, status=status.HTTP_201_CREATED)

    @action(detail=True, methods=['patch'])
    def approve_request(self, request, pk=None):
        user_request = self.get_object()
        if user_request.status != 'PENDING':
            return Response({"error": "Only pending requests can be approved."}, status=400)

        user_request.status = 'APPROVED'
        token = user_request.generate_invite_token()

       
        invite_link = f"http://localhost:5173/complete-registration/{token}"
        
        send_mail(
        subject="Complete your registration",
        message=f"Click here to complete your registration: {invite_link}",
        from_email="webmaster@localhost",
        recipient_list=[user_request.email],
)

        user_request.save()
        return Response({"status": user_request.status, "invite_link": invite_link})

    @action(detail=True, methods=['patch'])
    def resend_invite(self, request, pk=None):
        user_request = self.get_object()

        if user_request.status != 'APPROVED':
            return Response({"error": "Invite can only be resent for approved requests."}, status=400)

        if not user_request.invite_token or (user_request.invite_expires_at and timezone.now() > user_request.invite_expires_at):
            token = user_request.generate_invite_token()
        else:
            token = user_request.invite_token

        invite_link = f"http://localhost:5173/complete-registration/{token}"
        send_mail(
            subject="Complete your registration",
            message=f"Click this link to complete registration: {invite_link}",
            from_email="webmaster@localhost",
            recipient_list=[user_request.email],
        )

        return Response({"status": user_request.status, "invite_link": invite_link})
    
    @action(detail=True, methods=['patch'])
    def reject_request(self, request, pk=None):
        user_request = self.get_object()
        if user_request.status != 'PENDING':
            return Response({"error": "Only pending requests can be rejected."}, status=400)

        user_request.status = 'REJECTED'
        user_request.save()

        return Response({"status": user_request.status, "message": "Request has been rejected."})

    @action(detail=False, methods=['post'])
    def complete_registration(self, request):
        token = request.data.get('token')
        password = request.data.get('password')
        password_confirmation = request.data.get('password_confirmation')

        if not all([token, password, password_confirmation]):
            return Response({"error": "Token and passwords are required."}, status=400)

        try:
            user_request = UserRequest.objects.get(invite_token=token)
        except UserRequest.DoesNotExist:
            return Response({"error": "Invalid token."}, status=400)

        if not user_request.is_invite_valid(token):
            return Response({"error": "Token expired."}, status=400)

    
        payload = {
            "type": user_request.type,
            "email": user_request.email,
            "forename": user_request.forename,
            "surname": user_request.surname,
            "password": password,
            "password_confirmation": password_confirmation
        }
        try:
            response = requests.post(
                f"{settings.LARAVEL_BASE_URL}/api/register",
                json=payload,
            )
            if response.status_code != 201:
                return Response({"error": "Failed to register user in Laravel.", "details": response.json()}, status=500)
        except requests.RequestException as e:
            return Response({"error": str(e)}, status=500)

      
        user_request.status = 'COMPLETED'
        user_request.invite_token = None
        user_request.invite_expires_at = None
        user_request.save()

        return Response({"status": user_request.status, "message": "User registered successfully"})