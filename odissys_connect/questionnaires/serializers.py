from rest_framework import serializers
from .models import (
    ParticipantFeedback,
    ScwQuestionnaire,
    ResilienceQuestionnaire,
    SdqQuestionnaire,
)

"""

API Serializers for Questionnaire data

Probably best to move these into ./models.py at some point...

"""


class ScwQuestionnaireSerializer(serializers.ModelSerializer):
    class Meta:
        model = ScwQuestionnaire
        fields = "__all__"


class SdqQuestionnaireSerializer(serializers.ModelSerializer):
    class Meta:
        model = SdqQuestionnaire
        fields = "__all__"


class ResilienceQuestionnaireSerializer(serializers.ModelSerializer):
    class Meta:
        model = ResilienceQuestionnaire
        fields = "__all__"


class ParticipantFeedbackSerializer(serializers.ModelSerializer):
    class Meta:
        model = ParticipantFeedback
        fields = "__all__"
