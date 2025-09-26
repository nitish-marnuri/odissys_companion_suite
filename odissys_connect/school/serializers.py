from rest_framework import serializers
from .models import SchoolOnboardingRequest

class SchoolOnboardingRequestSerializer(serializers.ModelSerializer):
    class Meta:
        model = SchoolOnboardingRequest
        fields = '__all__'
        read_only_fields = ['status', 'submitted_by', 'reviewed_by', 'reviewed_at', 'created_at', 'updated_at']

    def create(self, validated_data):
        request = self.context['request']
        user = request.user
        laravel_id = getattr(user.profile, 'laravel_id', None)
        validated_data['submitted_by_id'] = laravel_id
        validated_data['submitted_by'] = f"{user.first_name} {user.last_name}".strip()

        return super().create(validated_data)
    

class SchoolUserSerializer(serializers.Serializer):
    user_id = serializers.IntegerField()
    school_id = serializers.IntegerField()
    is_gatekeeper = serializers.BooleanField(default=False)
    is_dsl = serializers.BooleanField(default=False)