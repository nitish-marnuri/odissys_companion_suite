from rest_framework.views import APIView
from rest_framework.response import Response
from rest_framework.permissions import AllowAny
from rest_framework import status
from django.conf import settings
import requests


class StaffHubSafeguardingRecentProxyView(APIView):
    """
    Proxy endpoint for Staff Hub Safeguarding: recent disclosures for a school.
    Forwards to Laravel /api/staff-hub/schools/{schoolId}/safeguarding/recent.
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
        url = f"{base}/staff-hub/schools/{school_id}/safeguarding/recent"

        # Pass through relevant query params like since_days and limit
        params = {}
        if 'since_days' in request.query_params:
            params['since_days'] = request.query_params.get('since_days')
        if 'limit' in request.query_params:
            params['limit'] = request.query_params.get('limit')

        try:
            # Translate export=csv → format=csv for Laravel
            out_params = dict(params)
            if request.query_params.get('export') == 'csv':
                out_params['format'] = 'csv'
            resp = requests.get(
                url,
                headers={
                    "Authorization": f"Bearer {token}",
                    "Accept": "application/json",
                },
                params=out_params,
            )
        except requests.exceptions.RequestException as ex:
            return Response({
                "detail": "Laravel request failed",
                "error": str(ex),
                "endpoint": url,
            }, status=502)

        if resp.status_code == 200:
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


class StaffHubSafeguardingShowProxyView(APIView):
    """
    Proxy endpoint for fetching a single safeguarding disclosure by id.
    Forwards to Laravel /api/staff-hub/safeguarding/disclosures/{id}
    """
    authentication_classes = []
    permission_classes = [AllowAny]

    def get(self, request, id: int):
        if not id:
            return Response({"detail": "id is required"}, status=status.HTTP_400_BAD_REQUEST)

        auth_header = (
            request.headers.get("Authorization")
            or request.META.get("HTTP_AUTHORIZATION")
            or request.META.get("Authorization")
        )
        if not auth_header or not auth_header.lower().startswith("bearer "):
            return Response({"detail": "Missing bearer token"}, status=status.HTTP_400_BAD_REQUEST)
        token = auth_header.split(" ", 1)[1].strip()

        base = getattr(settings, 'PHP_API_BASE_URL', 'http://localhost:80/api')
        url = f"{base}/staff-hub/safeguarding/disclosures/{id}"

        try:
            resp = requests.get(url, headers={
                "Authorization": f"Bearer {token}",
                "Accept": "application/json",
            })
        except requests.exceptions.RequestException as ex:
            return Response({
                "detail": "Laravel request failed",
                "error": str(ex),
                "endpoint": url,
            }, status=502)

        if resp.status_code == 200:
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
