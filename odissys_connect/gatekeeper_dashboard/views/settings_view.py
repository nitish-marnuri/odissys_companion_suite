from rest_framework.views import APIView
from rest_framework.response import Response
from rest_framework.permissions import IsAuthenticated
from gatekeeper_dashboard.authentication import LaravelSanctumAuthentication
from gatekeeper_dashboard.permissions import IsGatekeeper
from django.conf import settings
import requests


class GatekeeperSettingsView(APIView):
    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [IsAuthenticated, IsGatekeeper]

    def get(self, request, school_id: int):
        token = request.auth
        url = f"{settings.PHP_API_BASE_URL}/staff-hub/gatekeeper/schools/{school_id}/settings"
        resp = requests.get(url, headers={"Authorization": f"Bearer {token}"})
        return Response(resp.json(), status=resp.status_code)

    def put(self, request, school_id: int):
        token = request.auth
        url = f"{settings.PHP_API_BASE_URL}/staff-hub/gatekeeper/schools/{school_id}/settings"
        resp = requests.put(url, json=request.data, headers={"Authorization": f"Bearer {token}"})
        return Response(resp.json(), status=resp.status_code)
