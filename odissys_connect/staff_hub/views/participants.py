from rest_framework.views import APIView
from rest_framework.response import Response
from rest_framework.permissions import AllowAny
from rest_framework import status
from core.laravel_api import laravel_get_data
from django.conf import settings
import requests

class StaffHubParticipantsQuickListProxyView(APIView):
    """
    Proxy endpoint for Staff Hub Participants Quick List.
    Accepts a Laravel Sanctum Bearer token and forwards to Laravel /api/staff-hub/schools/{schoolId}/participants/simple.
    """
    authentication_classes = []
    permission_classes = [AllowAny]

    def get(self, request, school_id: int):
        if not school_id:
            return Response({"detail": "school_id is required"}, status=status.HTTP_400_BAD_REQUEST)

        auth_header = (
            request.headers.get("Authorization")
            or request.META.get("HTTP_AUTHORIZATION")
            or request.META.get("Authorization")
        )
        if not auth_header or not auth_header.lower().startswith("bearer "):
            return Response({"detail": "Missing bearer token"}, status=status.HTTP_400_BAD_REQUEST)
        token = auth_header.split(" ", 1)[1].strip()
        base = getattr(settings, 'PHP_API_BASE_URL', 'http://localhost:80/api')
        url = f"{base}/staff-hub/schools/{school_id}/participants/simple"
        try:
            # Build params explicitly to avoid DRF's URL_FORMAT_OVERRIDE (format=)
            params = {}
            # passthrough allowed filters if any are introduced later
            for key in request.query_params.keys():
                if key in ("since_days", "limit"):
                    params[key] = request.query_params.get(key)
            # Translate export=csv (client) -> format=csv (Laravel)
            export = request.query_params.get('export')
            if export == 'csv':
                params['format'] = 'csv'
            resp = requests.get(
                url,
                headers={
                    "Authorization": f"Bearer {token}",
                    # Keep Accept JSON; Laravel uses the format query string for CSV selection
                    "Accept": "application/json",
                },
                params=params,
            )
        except requests.exceptions.RequestException as ex:
            return Response({
                "detail": "Laravel request failed",
                "error": str(ex),
                "endpoint": url,
            }, status=502)

        if resp.status_code == 200:
            # CSV passthrough
            if request.query_params.get('export') == 'csv' or resp.headers.get('Content-Type','').startswith('text/csv'):
                r = Response(resp.content, status=status.HTTP_200_OK)
                r['Content-Type'] = resp.headers.get('Content-Type', 'text/csv')
                r['Content-Disposition'] = resp.headers.get('Content-Disposition', 'attachment')
                return r
            try:
                return Response(resp.json(), status=status.HTTP_200_OK)
            except Exception:
                return Response({"detail": "Unexpected non-JSON from Laravel", "body": resp.text}, status=200)

        try:
            body = resp.json()
        except Exception:
            body = {"detail": resp.text}
        return Response(body, status=resp.status_code)


class StaffHubParticipantsFlagsProxyView(APIView):
    """
    Proxy endpoint for Staff Hub Participants Flags (rule-based).
    Forwards to Laravel /api/staff-hub/schools/{schoolId}/participants/flags.
    """
    authentication_classes = []
    permission_classes = [AllowAny]

    def get(self, request, school_id: int):
        if not school_id:
            return Response({"detail": "school_id is required"}, status=status.HTTP_400_BAD_REQUEST)

        auth_header = (
            request.headers.get("Authorization")
            or request.META.get("HTTP_AUTHORIZATION")
            or request.META.get("Authorization")
        )
        if not auth_header or not auth_header.lower().startswith("bearer "):
            return Response({"detail": "Missing bearer token"}, status=status.HTTP_400_BAD_REQUEST)
        token = auth_header.split(" ", 1)[1].strip()
        base = getattr(settings, 'PHP_API_BASE_URL', 'http://localhost:80/api')
        url = f"{base}/staff-hub/schools/{school_id}/participants/flags"
        try:
            params = {}
            for key in request.query_params.keys():
                if key in ("since_days", "limit"):
                    params[key] = request.query_params.get(key)
            export = request.query_params.get('export')
            if export == 'csv':
                params['format'] = 'csv'
            resp = requests.get(
                url,
                headers={
                    "Authorization": f"Bearer {token}",
                    "Accept": "application/json",
                },
                params=params,
            )
        except requests.exceptions.RequestException as ex:
            return Response({
                "detail": "Laravel request failed",
                "error": str(ex),
                "endpoint": url,
            }, status=502)

        if resp.status_code == 200:
            # CSV passthrough
            if request.query_params.get('export') == 'csv' or resp.headers.get('Content-Type','').startswith('text/csv'):
                r = Response(resp.content, status=status.HTTP_200_OK)
                r['Content-Type'] = resp.headers.get('Content-Type', 'text/csv')
                r['Content-Disposition'] = resp.headers.get('Content-Disposition', 'attachment')
                return r
            try:
                return Response(resp.json(), status=status.HTTP_200_OK)
            except Exception:
                return Response({"detail": "Unexpected non-JSON from Laravel", "body": resp.text}, status=200)

        try:
            body = resp.json()
        except Exception:
            body = {"detail": resp.text}
        return Response(body, status=resp.status_code)
