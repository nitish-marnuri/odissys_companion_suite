Client API facade for Staff Hub endpoints.

- ping.js: GET auth/staff-hub/ping/ (Django proxy → Laravel /api/staff-hub/ping)
- overview.js: GET auth/staff-hub/overview/ (Django proxy → Laravel /api/staff-hub/overview)

Both expect a Sanctum bearer token to be set by the shared API client.
