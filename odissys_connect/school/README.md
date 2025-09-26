# School Onboarding & API Integration

---

## 1. Laravel (PHP) API

- **Added School APIs**
  - `GET /schools`
  - `GET /schools/{id}`
  - `POST /schools`
  - `DELETE /schools/{id}`

- **Added School-User Pivot APIs**
  - `GET /school-users/school/{schoolId}`
  - `POST /school-users`
  - `GET /school-users/{id}`
  - `PUT /school-users/{id}`
  - `DELETE /school-users/{id}`

- **Added Participant APIs**
  - `GET /participants`
  - `GET /participants/{id}`
  - `POST /participants`
  - `PUT /participants/{id}`
  - `DELETE /participants/{id}`

- **Added User APIs**
  - `GET /me/all` → Returns full user + assigned schools + flags (`is_gatekeeper`, `is_dsl`)

---

## 2. Django Proxy APIs (Backend for React)

Exposes simplified endpoints to React (all proxy to Laravel APIs):

- `onboarding/create/` → Create onboarding request
- `onboarding/list/` → List requests
- `onboarding/<id>` → Get request by ID
- `onboarding/<id>/review/` → Review request
- `participants/upload-excel/` → Upload Excel for participants
- `""` → List schools
- `school-users/update/` → Update school-user pivot
- `school-users/<school_id>/` → Get Laravel school-users
- `user/` → Get full user details

---

## 3. Authentication (Laravel Sanctum in Django)

- **Custom class:** `LaravelSanctumAuthentication` in `core/auth.py`
- **Steps:**
  1. Read `Authorization: Bearer <token>`
  2. Call Laravel `/me/all` API → fetch user + schools
  3. Create/update Django `User` with email/name
  4. Sync `UserProfile` with:
     - `laravel_id`
     - `role` (mapped to Django `Role`)
  5. Sync `UserSchoolRole` with school-specific flags (`is_gatekeeper`, `is_dsl`)
- **Usage in views:**
  ```python
  authentication_classes = [LaravelSanctumAuthentication]
  permission_classes = [permissions.IsAuthenticated]

## 4. Data Flow

1.	User logs in (Laravel) → gets Sanctum token
2.	React sends token → Django API
3.	Django validates via LaravelSanctumAuthentication
4.	Django proxies requests to Laravel APIs
5.	React receives simplified response from Django

## 5. Key Files
**Laravel**
- routes/api.php → defines all school/user/participant routes
- Controllers: SchoolApiController, SchoolUserApiController, ParticipantApiController, UserApiController
**Django**
- core/auth.py → LaravelSanctumAuthentication
- core/laravel_api.py → helper for Laravel API calls
- core/models.py → UserProfile, UserSchoolRole
- school/urls.py → Django onboarding + school endpoints
- school/views.py → API proxy views

