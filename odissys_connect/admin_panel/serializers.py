from rest_framework import serializers
from .models import Role  
from .models import UserRequest

class RoleSerializer(serializers.ModelSerializer):
    class Meta:
        model = Role
        fields = ['id', 'name', 'display_name', 'permissions']
        read_only_fields = ['id']

class UserRequestSerializer(serializers.ModelSerializer):
    class Meta: 
        model = UserRequest
        fields = [
            'id', 'email', 'forename', 'surname', 'type', 'school_id', 'school_name', 'justification', 'status', 'invite_token', 'invite_expires_at', 'created_at', 'updated_at', 
        ]
        read_only_fields = ['status', 'created_at', 'updated_at', 'invite_token', 'invite_expires_at']