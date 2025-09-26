from django.conf import settings
from django.utils.timezone import now
from rest_framework.response import Response
from rest_framework import generics, permissions, status
from rest_framework.views import APIView
from .models import SchoolOnboardingRequest
from .serializers import SchoolOnboardingRequestSerializer, SchoolUserSerializer
from core.auth import LaravelSanctumAuthentication
from core.permissions import IsAdminUserProfile
from school.services import SchoolService
from school.pagination import SchoolOnboardingRequestPagination
from rest_framework import filters
from rest_framework.exceptions import ValidationError, APIException
from django.core.files.storage import default_storage
from django.core.files.base import ContentFile
import os
from rest_framework.permissions import AllowAny


from django.contrib.auth import get_user_model
from notifications.services import NotificationService # Updated import

from core.laravel_api import laravel_get_users_by_role # Import the new API function
import requests # Import the requests library for handling potential network errors

User = get_user_model()

class SchoolOnboardingRequestCreateView(generics.CreateAPIView):
    queryset = SchoolOnboardingRequest.objects.all()
    serializer_class = SchoolOnboardingRequestSerializer
    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [permissions.IsAuthenticated]

    
    
    def perform_create(self, serializer):
        user = self.request.user
        laravel_id = getattr(user.profile, 'laravel_id', None)
        full_name = f"{user.first_name} {user.last_name}".strip()

        # This line saves the new school onboarding request to the database
        # and returns the created instance.
        onboarding_request = serializer.save(submitted_by_id=laravel_id, submitted_by=full_name)

        # Notify the Admin users after the object is successfully created
        try:
            # Get the Authorization header from the request
            auth_header = self.request.headers.get("Authorization")
            if not auth_header:
                raise APIException("Authorization header is missing.")
            
            # Extract the token (e.g., "Bearer YOUR_TOKEN" -> "YOUR_TOKEN")
            token = auth_header.split(" ")[1]
            

            # Use the new API function to get a list of all admin users
            admin_users_data = laravel_get_users_by_role(role='admin', token=token)

            # Create a NotificationService instance with the gatekeeper's email as the sender
            admin_notification_service = NotificationService(sender_email=user.email)

            # Send a notification to each admin user
            for admin_user_data in admin_users_data:
                # Find the corresponding Django User object by its Laravel ID
                try:
                    admin_user = User.objects.get(profile__laravel_id=admin_user_data['id'])
                    print(f"Found Django user: {admin_user.email}. Sending notification.")
                except User.DoesNotExist:
                    print(f"Django user for Laravel ID {admin_user_data['id']} not found. Skipping notification.")
                    continue

                # Iterate over the users returned by the API
                admin_notification_service.send_notification(
                    recipient=admin_user,
                    title="New School Onboarding Request",
                    message=f"A new school, '{onboarding_request.name}', has submitted an onboarding request. Please review the details.",
                    link=f"/admin/onboarding/{onboarding_request.id}/",
                    category="School Onboarding",
                    notif_type="INFO"
                )
        except (APIException, requests.exceptions.RequestException) as e:
            # Log the error but do not fail the request, as the primary action was successful.
            print(f"Failed to fetch or send admin notification: {e}")
        except Exception as e:
            print(f"An unexpected error occurred during admin notification: {e}")


        # Notify the Gatekeeper who submitted the request
        try:
            # Create a NotificationService instance with the default sender email
            gatekeeper_notification_service = NotificationService()
            
            gatekeeper_notification_service.send_notification(
                recipient=user,
                title="Request Submitted",
                message=f"Thank you for submitting the request to onboard '{onboarding_request.name}'. We will review it shortly.",
                link=f"/my-requests/{onboarding_request.id}/",
                category="School Onboarding",
                notif_type="SUCCESS"
            )
        except Exception as e:
            # Log the error but do not fail the request
            print(f"Failed to send gatekeeper notification: {e}")



class SchoolOnboardingRequestListView(generics.ListAPIView):
    serializer_class = SchoolOnboardingRequestSerializer
    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [permissions.IsAuthenticated, IsAdminUserProfile]
    pagination_class = SchoolOnboardingRequestPagination 
    filter_backends = [filters.OrderingFilter]
    ordering_fields  = ['name', 'created_at']
    ordering = ['-created_at']

    def get_queryset(self):
        queryset = SchoolOnboardingRequest.objects.all().order_by('-created_at')
        
        try:
            status_param = self.request.query_params.get('status')
            valid_statuses = ["PENDING", "APPROVED", "REJECTED", "REQUEST CHANGES"]

            if status_param:
                if status_param.upper() not in valid_statuses:
                    raise ValidationError({"error": f"Invalid status '{status_param}'. Allowed values: {valid_statuses}"})
                queryset = queryset.filter(status=status_param.upper())

            school_name = self.request.query_params.get('name')
            if school_name:
                queryset = queryset.filter(name__icontains=school_name)

            sector_params = self.request.query_params.getlist('sector')
            if sector_params:
                queryset = queryset.filter(sector__in=sector_params)

            date_from = self.request.query_params.get('date_from')
            date_to = self.request.query_params.get('date_to')
            if date_from:
                queryset = queryset.filter(created_at__date__gte=date_from)
            if date_to:
                queryset = queryset.filter(created_at__date__lte=date_to)

        except ValidationError:
            raise
        except Exception as e:  
            raise APIException({"error": f"An unexpected error occurred: {str(e)}"})

        return queryset

class GetSchoolOnboardingRequestById(generics.RetrieveAPIView):
    queryset = SchoolOnboardingRequest.objects.all()
    serializer_class = SchoolOnboardingRequestSerializer
    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [permissions.IsAuthenticated, IsAdminUserProfile]

class ReviewSchoolOnboardingView(APIView):
    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [IsAdminUserProfile]

    def post(self, request, pk):
        action = request.data.get("action")
        comments = request.data.get("comments", "")

        if action not in ["approve", "reject", "request_changes"]:
            return Response(
                {"error": "Invalid action. Must be 'approve', 'reject', or 'request_changes'."},
                status=status.HTTP_400_BAD_REQUEST
            )

        # Enforce mandatory comments for reject/request_changes
        if action in ["reject", "request_changes"] and not comments.strip():
            return Response(
                {"error": "Comments are required when rejecting or requesting changes."},
                status=status.HTTP_400_BAD_REQUEST
            )

        try:
            onboarding_request = SchoolOnboardingRequest.objects.get(pk=pk, status="PENDING")
        except SchoolOnboardingRequest.DoesNotExist:
            return Response({"error": "Onboarding request not found or already processed."}, status=status.HTTP_404_NOT_FOUND)

        user = request.user
        reviewer_id = getattr(user.profile, 'laravel_id', None)
        reviewer_name = f"{user.first_name} {user.last_name}".strip()

        # Instantiate the notification service
        notification_service = NotificationService()

        # Get the original submitter of the request
        try:
            recipient_user = User.objects.get(profile__laravel_id=onboarding_request.submitted_by_id)
        except User.DoesNotExist:
            # Log the error but don't fail the request
            print(f"User with ID {onboarding_request.submitted_by_id} does not exist. Notification cannot be sent.")
            recipient_user = None

        if action == "approve":
            auth_header = request.headers.get("Authorization")
            if not auth_header:
                return Response({"error": "Authorization header missing"}, status=status.HTTP_401_UNAUTHORIZED)

            result, code = SchoolService.approve_onboarding_request(
                onboarding_request=onboarding_request,
                auth_header=auth_header,
                reviewer_id=reviewer_id
            )
            if code == 200:
                result["comments"] = comments or "School has been approved."
                result["reviewed_by"] = reviewer_id

                # Notify the admin who approved the request
                try:
                    notification_service.send_notification(
                        recipient=user,
                        title="Request Approved",
                        message=f"You have approved the onboarding request for '{onboarding_request.name}'.",
                        link=f"/admin/onboarding/{onboarding_request.id}/",
                        category="School Onboarding",
                        notif_type="SUCCESS"
                    )
                except Exception as e:
                    print(f"Failed to send admin approval notification: {e}")

            return Response(result, status=code)

        # Reject or Request Changes
        if action == "reject":
            onboarding_request.status = "REJECTED"
            message = "School onboarding rejected successfully."

            # Notify the admin who rejected the request
            try:
                notification_service.send_notification(
                    recipient=user,
                    title="Request Rejected",
                    message=f"You have rejected the onboarding request for '{onboarding_request.name}'. Reason: {comments}",
                    link=f"/admin/onboarding/{onboarding_request.id}/",
                    category="School Onboarding",
                    notif_type="INFO"
                )
            except Exception as e:
                print(f"Failed to send admin rejection notification: {e}")

        elif action == "request_changes":
            onboarding_request.status = "REQUEST CHANGES"
            message = "Changes requested for school onboarding."

            # Notify the admin who requested changes
            try:
                notification_service.send_notification(
                    recipient=user,
                    title="Changes Requested",
                    message=f"You have requested changes for the onboarding request for '{onboarding_request.name}'. Comments: {comments}",
                    link=f"/admin/onboarding/{onboarding_request.id}/",
                    category="School Onboarding",
                    notif_type="INFO"
                )
            except Exception as e:
                print(f"Failed to send admin changes requested notification: {e}")

            # Notify the original user about the requested changes
            if recipient_user:
                try:
                    notification_service.send_notification(
                        recipient=recipient_user,
                        title="Onboarding Changes Requested",
                        message=f"Changes have been requested for your school onboarding request for '{onboarding_request.name}'. Reason: {comments}",
                        link=None,
                        category="School Onboarding",
                        notif_type="WARNING"
                    )
                except Exception as e:
                    print(f"Failed to send changes requested notification to user: {e}")

        onboarding_request.comments = comments
        onboarding_request.reviewed_by = reviewer_name
        onboarding_request.reviewedById = reviewer_id
        onboarding_request.reviewed_at = now()
        onboarding_request.save()

        return Response({
            "message": message,
            "school_id": onboarding_request.id,
            "school_name": onboarding_request.name,
            "comments": onboarding_request.comments,
            "reviewed_by": onboarding_request.reviewed_by,
            "reviewedById": onboarding_request.reviewedById
        }, status=status.HTTP_200_OK)
    
class ParticipantUploadExcelView(APIView):
    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [permissions.IsAuthenticated]

    def post(self, request):
        excel_file = request.FILES.get("file")
        if not excel_file:
            return Response({"error": "No file uploaded."}, status=status.HTTP_400_BAD_REQUEST)

        school_id = request.data.get("school_id")
        if not school_id:
            return Response({"error": "school_id parameter is required."}, status=status.HTTP_400_BAD_REQUEST)

        file_path = default_storage.save(f"tmp/{excel_file.name}", ContentFile(excel_file.read()))
        full_path = os.path.join(default_storage.location, file_path)

        auth_header = request.headers.get("Authorization")
        if not auth_header:
            return Response({"error": "Authorization header missing"}, status=status.HTTP_401_UNAUTHORIZED)

        try:
            results = SchoolService.create_participants_from_excel(
                file_path=full_path,
                auth_header=auth_header,
                school_id=school_id
            )
        except Exception as e:
            return Response({"error": f"Failed to process file: {str(e)}"}, status=status.HTTP_500_INTERNAL_SERVER_ERROR)
        finally:
            default_storage.delete(file_path)

        success_count = len([r for r in results if r["status"] == "success"])
        fail_count = len([r for r in results if r["status"] == "failed"])

        if fail_count == 0:
            return Response({
                "message": f"{success_count} participants created successfully.",
                "results": results
            }, status=status.HTTP_200_OK)

        # If duplicates exist → return 422
        if any("duplicate" in (str(r.get("error"))).lower() for r in results if r["status"] == "failed"):
            return Response({
                "message": f"{success_count} created, {fail_count} duplicates found.",
                "results": results
            }, status=status.HTTP_422_UNPROCESSABLE_ENTITY)

        # Other failures → 400
        return Response({
            "message": f"{success_count} created, {fail_count} failed.",
            "results": results
        }, status=status.HTTP_400_BAD_REQUEST)
    
class SchoolListView(APIView):
    authentication_classes = []  
    permission_classes = [AllowAny] 

    def get(self, request):
        
       
        schools, code = SchoolService.get_all_schools()
        return Response(schools, status=code)
    
class UpdateSchoolUserView(APIView):
    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [permissions.IsAuthenticated]

    def put(self, request):
        serializer = SchoolUserSerializer(data=request.data)
        serializer.is_valid(raise_exception=True)

        data = serializer.validated_data
        user = request.user
        laravel_id = getattr(user.profile, 'laravel_id', None)

        auth_header = request.headers.get("Authorization")
        if not auth_header:
            return Response({"error": "Authorization header missing"}, status=401)

        # Prevent updating your own role
        if int(data['user_id']) == int(laravel_id):
            return Response({"error": "You cannot update your own role."}, status=403)

        # Fetch the PHP pivot_id for this user & school
        try:
            school_users = SchoolService.laravel_get_school_users(data['school_id'], token=auth_header.split(" ")[1])
            user_record = next((u for u in school_users if u['user_id'] == data['user_id']), None)
            if not user_record:
                return Response({"error": "School user not found in PHP system."}, status=404)

            # Check if user is already a gatekeeper
            if user_record.get("is_gatekeeper") and data.get("is_gatekeeper", False):
                return Response({"error": "This user is already a gatekeeper."}, status=400)

            pivot_id = user_record['id']
        except Exception as e:
            return Response({"error": f"Failed to fetch school user: {str(e)}"}, status=502)

        # Update the school user
        result, code = SchoolService.update_school_user(
            pivot_id=pivot_id,
            school_id=data['school_id'],
            user_id=data['user_id'],
            is_gatekeeper=data.get('is_gatekeeper', False),
            is_dsl=data.get('is_dsl', False),
            auth_header=auth_header
        )
        return Response(result, status=code)
    
class LaravelSchoolUsersView(APIView):
    """
    Proxy endpoint to fetch school users by school_id from Laravel API.
    """
    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [permissions.IsAuthenticated]

    def get(self, request, school_id):
        token = request.headers.get("Authorization", "").replace("Bearer ", "")
        if not token:
            return Response({"error": "Authorization header missing"}, status=status.HTTP_401_UNAUTHORIZED)
        try:
            users = SchoolService.laravel_get_school_users(school_id, token)
            return Response(users, status=status.HTTP_200_OK)
        except Exception as e:
            return Response({"error": str(e)}, status=status.HTTP_500_INTERNAL_SERVER_ERROR)