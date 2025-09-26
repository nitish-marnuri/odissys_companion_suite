from rest_framework.views import APIView
from rest_framework.response import Response
from rest_framework.permissions import IsAuthenticated
from rest_framework import status
from django.conf import settings
import requests

from gatekeeper_dashboard.authentication import LaravelSanctumAuthentication
from gatekeeper_dashboard.permissions import IsGatekeeper


class BaseGatekeeperProxy(APIView):
    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [IsAuthenticated, IsGatekeeper]

    def _bearer(self, request):
        token = request.auth
        return {"Authorization": f"Bearer {token}"}


class GatekeeperStaffListView(BaseGatekeeperProxy):
    def get(self, request):
        url = f"{settings.PHP_API_BASE_URL}/staff-hub/gatekeeper/staff"
        resp = requests.get(url, headers=self._bearer(request))
        data = resp.json() if resp.headers.get("Content-Type", "").startswith("application/json") else {}
        return Response(data, status=resp.status_code)


class GatekeeperStaffAddView(BaseGatekeeperProxy):
    def post(self, request):
        url = f"{settings.PHP_API_BASE_URL}/staff-hub/gatekeeper/staff/add"
        resp = requests.post(url, json=request.data, headers=self._bearer(request))
        data = resp.json() if resp.headers.get("Content-Type", "").startswith("application/json") else {}
        return Response(data, status=resp.status_code)


class GatekeeperStaffEditView(BaseGatekeeperProxy):
    def put(self, request, user_id: int):
        url = f"{settings.PHP_API_BASE_URL}/staff-hub/gatekeeper/staff/{user_id}/edit"
        resp = requests.put(url, json=request.data, headers=self._bearer(request))
        data = resp.json() if resp.headers.get("Content-Type", "").startswith("application/json") else {}
        return Response(data, status=resp.status_code)


class GatekeeperStaffToggleStatusView(BaseGatekeeperProxy):
    def post(self, request, user_id: int):
        url = f"{settings.PHP_API_BASE_URL}/staff-hub/gatekeeper/staff/{user_id}/toggle-status"
        resp = requests.post(url, headers=self._bearer(request))
        data = resp.json() if resp.headers.get("Content-Type", "").startswith("application/json") else {}
        return Response(data, status=resp.status_code)


class GatekeeperStaffAuditLogView(BaseGatekeeperProxy):
    def get(self, request):
        url = f"{settings.PHP_API_BASE_URL}/staff-hub/gatekeeper/staff/audit-log"
        resp = requests.get(url, headers=self._bearer(request))
        data = resp.json() if resp.headers.get("Content-Type", "").startswith("application/json") else {}
        return Response(data, status=resp.status_code)
