from rest_framework.decorators import api_view, authentication_classes
from rest_framework.views import APIView
from rest_framework.response import Response
from rest_framework import permissions, status
from core.auth import LaravelSanctumAuthentication
from core.laravel_api import laravel_get_data

from .models import (
    ResilienceQuestionnaire,
    ScwQuestionnaire,
    SdqQuestionnaire,
    ParticipantFeedback,
)
from .serializers import (
    ResilienceQuestionnaireSerializer,
    ScwQuestionnaireSerializer,
    SdqQuestionnaireSerializer,
    ParticipantFeedbackSerializer,
)

"""

    SCW Questionnaire Proxy Endpoints

"""


class ScwsQuestionnaireView(APIView):
    """
    Returns all SCW questionnaires.
    """

    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [permissions.IsAuthenticated]

    def get(self, request):
        try:
            data = laravel_get_data("scws-questionnaires", request.auth)
            return Response(data)
        except Exception as e:
            return Response(
                {"error": str(e)}, status=status.HTTP_500_INTERNAL_SERVER_ERROR
            )


class ScwsQuestionnaireByIDView(APIView):
    """
    Returns one questionnaires by ID.
    """

    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [permissions.IsAuthenticated]

    def get(self, request):
        questionnaire_id = request.GET.get("id")

        try:
            endpoint = f"scws-questionnaires/{questionnaire_id}"
            data = laravel_get_data(endpoint, request.auth)
            return Response(data)
        except Exception as e:
            return Response(
                {"error": str(e)}, status=status.HTTP_500_INTERNAL_SERVER_ERROR
            )


class ScwsCompletionStatsView(APIView):
    """
    Returns all completion stats for SCW questionnaires.
    """

    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [permissions.IsAuthenticated]

    def get(self, request):
        try:
            data = laravel_get_data("scws-questionnaires", request.auth)
            return Response(data)
        except Exception as e:
            return Response(
                {"error": str(e)}, status=status.HTTP_500_INTERNAL_SERVER_ERROR
            )


class ScwsSchoolCompletionRateView(APIView):
    """
    Returns completion rate for SCW questionnaires by school.
    """

    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [permissions.IsAuthenticated]

    def get(self, request, school_id):
        try:
            endpoint = f"schools/{school_id}/scws-completion-rate"
            data = laravel_get_data(endpoint, request.auth)
            return Response(data)
        except Exception as e:
            return Response(
                {"error": str(e)}, status=status.HTTP_500_INTERNAL_SERVER_ERROR
            )


"""

    SDQ Questionnaire Proxy Endpoints

"""


# SDQ Questionnaire Views
class SdqQuestionnaireView(APIView):
    """
    Returns all SDQ questionnaires.
    """

    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [permissions.IsAuthenticated]

    def get(self, request):
        try:
            data = laravel_get_data("sdq-questionnaires", request.auth)
            return Response(data)
        except Exception as e:
            return Response(
                {"error": str(e)}, status=status.HTTP_500_INTERNAL_SERVER_ERROR
            )


class SdqQuestionnaireByIDView(APIView):
    """
    Returns one SDQ questionnaire by ID.
    """

    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [permissions.IsAuthenticated]

    def get(self, request):
        questionnaire_id = request.GET.get("id")

        try:
            endpoint = f"sdq-questionnaires/{questionnaire_id}"
            data = laravel_get_data(endpoint, request.auth)
            return Response(data)
        except Exception as e:
            return Response(
                {"error": str(e)}, status=status.HTTP_500_INTERNAL_SERVER_ERROR
            )


class SdqCompletionStatsView(APIView):
    """
    Returns all completion stats for SDQ questionnaires.
    """

    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [permissions.IsAuthenticated]

    def get(self, request):
        try:
            data = laravel_get_data("sdq-completion-stats", request.auth)
            return Response(data)
        except Exception as e:
            return Response(
                {"error": str(e)}, status=status.HTTP_500_INTERNAL_SERVER_ERROR
            )


class SdqSchoolCompletionRateView(APIView):
    """
    Returns completion rate for SDQ questionnaires by school.
    """

    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [permissions.IsAuthenticated]

    def get(self, request, school_id):
        try:
            endpoint = f"schools/{school_id}/sdq-completion-rate"
            data = laravel_get_data(endpoint, request.auth)
            return Response(data)
        except Exception as e:
            return Response(
                {"error": str(e)}, status=status.HTTP_500_INTERNAL_SERVER_ERROR
            )


"""

    Resilience Questionnaire Proxy Endpoints

"""


# Resilience Questionnaire Views
class ResilienceQuestionnaireView(APIView):
    """
    Returns all Resilience questionnaires.
    """

    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [permissions.IsAuthenticated]

    def get(self, request):
        try:
            data = laravel_get_data("resilience-questionnaires", request.auth)
            return Response(data)
        except Exception as e:
            return Response(
                {"error": str(e)}, status=status.HTTP_500_INTERNAL_SERVER_ERROR
            )


class ResilienceQuestionnaireByIDView(APIView):
    """
    Returns one Resilience questionnaire by ID.
    """

    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [permissions.IsAuthenticated]

    def get(self, request):
        questionnaire_id = request.GET.get("id")

        try:
            endpoint = f"resilience-questionnaires/{questionnaire_id}"
            data = laravel_get_data(endpoint, request.auth)
            return Response(data)
        except Exception as e:
            return Response(
                {"error": str(e)}, status=status.HTTP_500_INTERNAL_SERVER_ERROR
            )


class ResilienceCompletionStatsView(APIView):
    """
    Returns all completion stats for Resilience questionnaires.
    """

    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [permissions.IsAuthenticated]

    def get(self, request):
        try:
            data = laravel_get_data("resilience-completion-stats", request.auth)
            return Response(data)
        except Exception as e:
            return Response(
                {"error": str(e)}, status=status.HTTP_500_INTERNAL_SERVER_ERROR
            )


class ResilienceSchoolCompletionRateView(APIView):
    """
    Returns completion rate for Resilience questionnaires by school.
    """

    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [permissions.IsAuthenticated]

    def get(self, request, school_id):
        try:
            endpoint = f"schools/{school_id}/resilience-completion-rate"
            data = laravel_get_data(endpoint, request.auth)
            return Response(data)
        except Exception as e:
            return Response(
                {"error": str(e)}, status=status.HTTP_500_INTERNAL_SERVER_ERROR
            )


"""

    Participant Feedback Questionnaire Proxy Endpoints

"""


class ParticipantFeedbackView(APIView):
    """
    Returns all Participant Feedback questionnaires.
    """

    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [permissions.IsAuthenticated]

    def get(self, request):
        try:
            data = laravel_get_data("participant-feedback-questionnaires", request.auth)
            return Response(data)
        except Exception as e:
            return Response(
                {"error": str(e)}, status=status.HTTP_500_INTERNAL_SERVER_ERROR
            )


class ParticipantFeedbackByIDView(APIView):
    """
    Returns one Participant Feedback questionnaire by ID.
    """

    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [permissions.IsAuthenticated]

    def get(self, request):
        questionnaire_id = request.GET.get("id")

        try:
            endpoint = f"participant-feedback-questionnaires/{questionnaire_id}"
            data = laravel_get_data(endpoint, request.auth)
            return Response(data)
        except Exception as e:
            return Response(
                {"error": str(e)}, status=status.HTTP_500_INTERNAL_SERVER_ERROR
            )


class ParticipantFeedbackCompletionStatsView(APIView):
    """
    Returns all completion stats for Participant Feedback questionnaires.
    """

    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [permissions.IsAuthenticated]

    def get(self, request):
        try:
            data = laravel_get_data(
                "participant-feedback-completion-stats", request.auth
            )
            return Response(data)
        except Exception as e:
            return Response(
                {"error": str(e)}, status=status.HTTP_500_INTERNAL_SERVER_ERROR
            )


class ParticipantFeedbackSchoolCompletionRateView(APIView):
    """
    Returns completion rate for Participant Feedback questionnaires by school.
    """

    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [permissions.IsAuthenticated]

    def get(self, request, school_id):
        try:
            endpoint = f"schools/{school_id}/participant-feedback-completion-rate"
            data = laravel_get_data(endpoint, request.auth)
            return Response(data)
        except Exception as e:
            return Response(
                {"error": str(e)}, status=status.HTTP_500_INTERNAL_SERVER_ERROR
            )


"""

    Django-specific API routes. NOT proxies. 

"""
"""

SCW Questionnaire endpoints

"""
@api_view(["GET"])
@authentication_classes([LaravelSanctumAuthentication])
def scw_all_questionnaires(request):
    """
    Return SCW ALL questionnaires
    Optional manual filters: participant_id, questionnaire_answers.
    """
    queryset = ScwQuestionnaire.objects.all()

    participant_id = request.query_params.get("participant_id")
    if participant_id:
        queryset = queryset.filter(participant_id=participant_id)

    questionnaire_answers = request.query_params.get("questionnaire_answers")
    if questionnaire_answers:
        queryset = queryset.filter(questionnaire_answers__icontains=questionnaire_answers)

    serializer = ScwQuestionnaireSerializer(queryset, many=True)
    return Response(serializer.data)

@api_view(["GET"])
@authentication_classes([LaravelSanctumAuthentication])
def scw_questionnaires_by_participant(request):
    """
    Return ALL SCW questionnaires for a specific participant.
    """
    participant_id = request.query_params.get("participant_id")
    if not participant_id:
        return Response(
            {"error": "participant_id parameter required"},
            status=status.HTTP_400_BAD_REQUEST,
        )

    questionnaires = ScwQuestionnaire.objects.filter(participant_id=participant_id)
    serializer = ScwQuestionnaireSerializer(questionnaires, many=True)
    return Response(serializer.data)


@api_view(["GET"])
@authentication_classes([LaravelSanctumAuthentication])
def scw_completed_questionnaires(request):
    """
    Return ALL completed SCW questionnaires.
    """
    questionnaires = ScwQuestionnaire.objects.filter(completed=True)
    serializer = ScwQuestionnaireSerializer(questionnaires, many=True)
    return Response(serializer.data)

"""

SDQ Questionnaire endpoints

"""

@api_view(["GET"])
@authentication_classes([LaravelSanctumAuthentication])
def sdq_all_questionnaires(request):
    """
    Return SDQ ALL questionnaires
    Optional manual filters: participant_id, questionnaire_answers.
    """
    queryset = SdqQuestionnaire.objects.all()

    participant_id = request.query_params.get("participant_id")
    if participant_id:
        queryset = queryset.filter(participant_id=participant_id)

    questionnaire_answers = request.query_params.get("questionnaire_answers")
    if questionnaire_answers:
        queryset = queryset.filter(questionnaire_answers__icontains=questionnaire_answers)

    serializer = SdqQuestionnaireSerializer(queryset, many=True)
    return Response(serializer.data)

@api_view(["GET"])
@authentication_classes([LaravelSanctumAuthentication])
def sdq_questionnaires_by_participant(request):
    """
    Return ALL SDQ questionnaires for a specific participant.
    """
    participant_id = request.query_params.get("participant_id")
    if not participant_id:
        return Response(
            {"error": "participant_id parameter required"},
            status=status.HTTP_400_BAD_REQUEST,
        )

    questionnaires = SdqQuestionnaire.objects.filter(participant_id=participant_id)
    serializer = SdqQuestionnaireSerializer(questionnaires, many=True)
    return Response(serializer.data)


@api_view(["GET"])
@authentication_classes([LaravelSanctumAuthentication])
def sdq_completed_questionnaires(request):
    """
    Return ALL completed SDQ questionnaires.
    """
    questionnaires = SdqQuestionnaire.objects.filter(completed=True)
    serializer = SdqQuestionnaireSerializer(questionnaires, many=True)
    return Response(serializer.data)

"""

Resilience Questionnaire endpoints

"""

@api_view(["GET"])
@authentication_classes([LaravelSanctumAuthentication])
def resilience_all_questionnaires(request):
    """
    Return Resilience ALL questionnaires
    Optional manual filters: participant_id, questionnaire_answers.
    """
    queryset = ResilienceQuestionnaire.objects.all()

    participant_id = request.query_params.get("participant_id")
    if participant_id:
        queryset = queryset.filter(participant_id=participant_id)

    questionnaire_answers = request.query_params.get("questionnaire_answers")
    if questionnaire_answers:
        queryset = queryset.filter(questionnaire_answers__icontains=questionnaire_answers)

    serializer = ResilienceQuestionnaireSerializer(queryset, many=True)
    return Response(serializer.data)

@api_view(["GET"])
@authentication_classes([LaravelSanctumAuthentication])
def resilience_questionnaires_by_participant(request):
    """
    Return ALL SDQ questionnaires for a specific participant.
    """
    participant_id = request.query_params.get("participant_id")
    if not participant_id:
        return Response(
            {"error": "participant_id parameter required"},
            status=status.HTTP_400_BAD_REQUEST,
        )

    questionnaires = ResilienceQuestionnaire.objects.filter(participant_id=participant_id)
    serializer = ResilienceQuestionnaireSerializer(questionnaires, many=True)
    return Response(serializer.data)


@api_view(["GET"])
@authentication_classes([LaravelSanctumAuthentication])
def resilience_completed_questionnaires(request):
    """
    Return ALL completed Resilience questionnaires.
    """
    questionnaires = ResilienceQuestionnaire.objects.filter(completed=True)
    serializer = ResilienceQuestionnaireSerializer(questionnaires, many=True)
    return Response(serializer.data)

"""

Participant Feedback Questionnaire endpoints

"""

@api_view(["GET"])
@authentication_classes([LaravelSanctumAuthentication])
def participant_feedback_all_questionnaires(request):
    """
    Return Participant Feedback ALL questionnaires
    Optional manual filters: participant_id, questionnaire_answers.
    """
    queryset = ParticipantFeedback.objects.all()

    participant_id = request.query_params.get("participant_id")
    if participant_id:
        queryset = queryset.filter(participant_id=participant_id)

    questionnaire_answers = request.query_params.get("questionnaire_answers")
    if questionnaire_answers:
        queryset = queryset.filter(questionnaire_answers__icontains=questionnaire_answers)

    serializer = ParticipantFeedbackSerializer(queryset, many=True)
    return Response(serializer.data)

@api_view(["GET"])
@authentication_classes([LaravelSanctumAuthentication])
def participant_feedback_by_participant(request):
    """
    Return ALL Participant feedback questionnaires for a specific participant.
    """
    participant_id = request.query_params.get("participant_id")
    if not participant_id:
        return Response(
            {"error": "participant_id parameter required"},
            status=status.HTTP_400_BAD_REQUEST,
        )

    questionnaires = ParticipantFeedback.objects.filter(participant_id=participant_id)
    serializer = ParticipantFeedbackSerializer(questionnaires, many=True)
    return Response(serializer.data)


@api_view(["GET"])
@authentication_classes([LaravelSanctumAuthentication])
def participant_feedback_completed_questionnaires(request):
    """
    Return ALL completed Participant feedback questionnaires.
    """
    questionnaires = ParticipantFeedback.objects.filter(completed=True)
    serializer = ParticipantFeedbackSerializer(questionnaires, many=True)
    return Response(serializer.data)