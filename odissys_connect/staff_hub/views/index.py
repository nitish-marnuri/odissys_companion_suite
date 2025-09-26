from rest_framework.views import APIView
from rest_framework.response import Response
from rest_framework.permissions import AllowAny
from rest_framework import status
from core.laravel_api import laravel_get_data
from django.conf import settings
import requests


class StaffHubPingProxyView(APIView):
	# No DRF auth here; this endpoint proxies the token to Laravel and returns its decision
	authentication_classes = []
	permission_classes = [AllowAny]

	def get(self, request):
		# Support both DRF Request.headers and the raw WSGI environ for tests/servers
		auth_header = (
			request.headers.get("Authorization")
			or request.META.get("HTTP_AUTHORIZATION")
			or request.META.get("Authorization")
		)
		if not auth_header or not auth_header.lower().startswith("bearer "):
			return Response({"detail": "Missing bearer token"}, status=status.HTTP_400_BAD_REQUEST)
		token = auth_header.split(" ", 1)[1].strip()
		base = getattr(settings, 'PHP_API_BASE_URL', 'http://localhost:80/api')
		url = f"{base}/staff-hub/ping"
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
			try:
				return Response(resp.json(), status=200)
			except Exception:
				return Response({"detail": "Unexpected non-JSON from Laravel", "body": resp.text}, status=200)
		try:
			body = resp.json()
		except Exception:
			body = {"detail": resp.text}
		return Response(body, status=resp.status_code)


class StaffHubOverviewProxyView(APIView):
	"""
	Proxy endpoint for Staff Hub Overview.
	Accepts a Laravel Sanctum Bearer token and forwards to Laravel /api/staff-hub/overview.
	"""
	authentication_classes = []
	permission_classes = [AllowAny]

	def get(self, request):
		auth_header = (
			request.headers.get("Authorization")
			or request.META.get("HTTP_AUTHORIZATION")
			or request.META.get("Authorization")
		)
		if not auth_header or not auth_header.lower().startswith("bearer "):
			return Response({"detail": "Missing bearer token"}, status=status.HTTP_400_BAD_REQUEST)
		token = auth_header.split(" ", 1)[1].strip()
		base = getattr(settings, 'PHP_API_BASE_URL', 'http://localhost:80/api')
		url = f"{base}/staff-hub/overview"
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
			try:
				return Response(resp.json(), status=status.HTTP_200_OK)
			except Exception:
				return Response({"detail": "Unexpected non-JSON from Laravel", "body": resp.text}, status=200)
		try:
			body = resp.json()
		except Exception:
			body = {"detail": resp.text}
		return Response(body, status=resp.status_code)
