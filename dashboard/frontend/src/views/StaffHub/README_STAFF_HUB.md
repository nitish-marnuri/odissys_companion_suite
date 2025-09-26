# Staff Hub and Gatekeeper Architecture

This document describes the current routes, guards, and enforcement across the frontend, Django proxies, and Laravel APIs for the Staff Hub and Gatekeeper dashboard.

## Current architecture

- Staff Hub (outer shell) is available to Staff users only.
- Gatekeeper (inner shell) is available only to users with gatekeeper privileges.
- Frontend gating uses lightweight capability pings; server-side enforcement uses middleware.
- Legacy Gatekeeper-only shell is deprecated; routes now nest under Staff Hub.

## Backend (Laravel)

- Route namespaces mirror the UI shells:
  - `/api/staff-hub/ping` → capability ping for authenticated users (returns staff/gatekeeper flags).
  - `/api/staff-hub/gatekeeper/ping` → capability ping for gatekeepers only.
- Middleware:
  - `EnsureGatekeeper`: blocks non-gatekeepers with 403; attaches `gatekeeper_school_ids` to the request.
- Ping responses include role and scope:
  - `user_id`, `user_type`, `is_admin`, `is_staff`, `is_gatekeeper`, `gatekeeper_schools` (array of schools the user can act on as GK).
- Key files:
  - `php/routes/api.php`: defines `staff-hub` and nested `gatekeeper` routes.
  - `php/app/Http/Middleware/EnsureGatekeeper.php`: gatekeeper enforcement.
  - `php/app/Http/Controllers/CompanionApis/Hub/HubPingController.php`: Staff Hub ping.
  - `php/app/Http/Controllers/CompanionApis/Gatekeeper/GatekeeperPingController.php`: Gatekeeper ping.

## Backend (Django DRF proxies)

- Proxies forward the user’s Bearer token to Laravel and return the ping payloads:
  - `/api/auth/staff-hub/ping/` → forwards to Laravel `staff-hub/ping`.
  - `/api/auth/gatekeeper/ping/` → forwards to Laravel `staff-hub/gatekeeper/ping`.
- Authentication nuance:
  - Admin is not implicitly a gatekeeper; GK role is derived from `gatekeeper_schools`.
- Key files:
  - `odissys_connect/config/urls.py`: includes Staff Hub and Gatekeeper auth routes.
  - `odissys_connect/core/urls.py`: Staff Hub ping proxy route.
  - `odissys_connect/gatekeeper_dashboard/urls.py`: Gatekeeper ping route.
  - `odissys_connect/gatekeeper_dashboard/views/ping_view.py`: forwards GK ping.
  - `odissys_connect/gatekeeper_dashboard/authentication.py`: Laravel Sanctum auth + GK role derivation.

## Frontend (React Router)

- Nested shells:
  - `/staff-hub` → outer shell; guarded by a loader that calls Staff Hub ping.
  - `/staff-hub/gatekeeper` → inner shell; guarded by a loader that calls Gatekeeper ping.
- Staff Hub conditionally shows GK links when `is_gatekeeper` is true and `gatekeeper_schools` is non-empty.
- Legacy Gatekeeper entry points redirect into `/staff-hub/gatekeeper`.
- Key files:
  - `dashboard/frontend/src/Routes/routes.js`: route tree, guards, and legacy redirects.
  - `dashboard/frontend/src/views/StaffHub/index.jsx`: outer shell with conditional GK section.
  - `dashboard/frontend/src/views/GatekeeperDashboard/GatekeeperShell.jsx`: inner shell (mounted); old GK `index.jsx` is deprecated.

## Access rules

- Staff Hub requires authenticated Staff access (401 redirects to login; 403 redirects to home).
- Gatekeeper access requires at least one gatekeeper school; enforced server-side by middleware and surfaced client-side by ping.
- Admin role does not grant implicit Gatekeeper access.

## Testing and data setup

- Seeders and Artisan commands provide deterministic users and GK pivots (e.g., `admin@odissys.test`, `gk@odissys.test`, `staff@odissys.test`).
- A PowerShell script automates: seeding, token minting, ping checks, and toggling GK; supports Docker execution and PowerShell 5.1.
- Intended use: validate Staff Hub ping for Staff users and Gatekeeper ping only for GK users.

## What’s deferred

- Beyond the pings, Gatekeeper admin endpoints (staff management, invites, settings, exports, audit) are not implemented yet; they’ll live under `/api/staff-hub/gatekeeper/schools/{id}/...` with Django proxies and React views to follow.

