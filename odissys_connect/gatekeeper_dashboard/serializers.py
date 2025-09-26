"""
UserSummarySerializer is used to keep user-related responses simple yet consistent.

There are two serializers for TrustedStaff:

    - One for full detail (TrustedStaffSerializer)

    - One for basic creation/edit (TrustedStaffCreateSerializer)

"""

from rest_framework import serializers
from .models import School, TrustedStaff, StaffAuditLog
from django.contrib.auth import get_user_model

User = get_user_model()

class UserSummarySerializer(serializers.ModelSerializer):
    class Meta:
        model = User
        fields = ['id', 'first_name', 'last_name', 'email']


class SchoolSerializer(serializers.ModelSerializer):
    gatekeeper = UserSummarySerializer(read_only=True)

    class Meta:
        model = School
        fields = ['id', 'name', 'address', 'postcode', 'gatekeeper', 'created_at', 'updated_at']


class TrustedStaffSerializer(serializers.ModelSerializer):
    user = UserSummarySerializer(read_only=True)

    class Meta:
        model = TrustedStaff
        fields = ['id', 'user', 'school', 'is_active', 'assigned_at']


class TrustedStaffCreateSerializer(serializers.ModelSerializer):
    class Meta:
        model = TrustedStaff
        fields = ['user', 'school']


class StaffAuditLogSerializer(serializers.ModelSerializer):
    staff = serializers.PrimaryKeyRelatedField(read_only=True)
    performed_by = UserSummarySerializer(read_only=True)

    class Meta:
        model = StaffAuditLog
        fields = ['id', 'staff', 'action', 'performed_by', 'timestamp', 'notes']
