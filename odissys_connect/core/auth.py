from rest_framework.authentication import BaseAuthentication
from rest_framework.exceptions import AuthenticationFailed
from core.laravel_api import laravel_get_full_user
from django.contrib.auth import get_user_model
from core.models import UserProfile, UserSchoolRole  
from admin_panel.models import Role

User = get_user_model()

class LaravelSanctumAuthentication(BaseAuthentication):
    def authenticate(self, request):
        auth_header = request.headers.get('Authorization')
        if not auth_header:
            return None

        try:
            token = auth_header.split(' ')[1]  # Get token from "Bearer <token>"
            user_data = laravel_get_full_user(token)

            if not user_data:
                raise AuthenticationFailed('Invalid token')

            # Extract Laravel user details
            laravel_id = str(user_data.get('id'))
            email = user_data.get('email')
            first_name = user_data.get('forename', '')
            last_name = user_data.get('surname', '')
            role = user_data.get('type')

            # Get or create Django user
            user, _ = User.objects.get_or_create(
                email=email,
                defaults={
                    'username': email,  # Django username required
                    'first_name': first_name,
                    'last_name': last_name,
                }
            )

            # Ensure profile exists
            profile, _ = UserProfile.objects.get_or_create(user=user)

            updated = False
            if profile.laravel_id != laravel_id:
                profile.laravel_id = laravel_id
                updated = True
            role_obj = None
            if role:  # if Laravel returned a role type
                try:
                    role_obj = Role.objects.get(name=role)  # Match the Laravel role name
                except Role.DoesNotExist:
                    role_obj = None  # No matching role found in our DB

            if profile.role != role_obj:
                profile.role = role_obj
                updated = True
            if updated:
                profile.save()

            # Update per-school flags
            schools = user_data.get('schools', [])
            existing_roles = {sr.school_id: sr for sr in profile.school_roles.all()}

            for school in schools:
                school_id = school.get('school_id')
                school_name = school.get('name', '')
                is_gatekeeper = school.get('is_gatekeeper', False)
                is_dsl = school.get('is_dsl', False)

                if school_id in existing_roles:
                    sr = existing_roles[school_id]
                    changed = False
                    if sr.school_name != school_name:
                        sr.school_name = school_name
                        changed = True
                    if sr.is_gatekeeper != is_gatekeeper:
                        sr.is_gatekeeper = is_gatekeeper
                        changed = True
                    if sr.is_dsl != is_dsl:
                        sr.is_dsl = is_dsl
                        changed = True
                    if changed:
                        sr.save()
                else:
                    UserSchoolRole.objects.create(
                        profile=profile,
                        school_id=school_id,
                        school_name=school_name,
                        is_gatekeeper=is_gatekeeper,
                        is_dsl=is_dsl
                    )

            return (user, token)

        except Exception as e:
            raise AuthenticationFailed(str(e))
