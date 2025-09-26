Checklist:
- Create basic users/school only (lightweight).
- Or run the full DatabaseSeeder (adds factories/data).
- Optionally mint tokens and toggle GK flag.

Note on Docker commands
- Use the Compose service name, not the container name, with `docker compose exec`.
- In this project the service is `php` (container name is `laravel_web`).
- If you prefer using the container name, use `docker exec -it laravel_web ...` instead.

Option A — Lightweight users/school only (RoleScenarioSeeder)
- Host
```powershell
cd .\php
php artisan migrate
php artisan db:seed --class=Database\Seeders\RoleScenarioSeeder
```
- Docker
```powershell
docker compose exec php php artisan migrate
docker compose exec php php artisan db:seed --class='Database\Seeders\RoleScenarioSeeder'
```
What you get:
- School “Test School”
- Users:
  - admin@odissys.test (Admin, GK on Test School; password: password)
  - staff@odissys.test (Staff, not GK; password: password)
- The seeder prints the School ID and user emails.

Option B — Full data (includes factories)
- Host
```powershell
cd .\php
php artisan migrate
php artisan db:seed
```
- Docker
```powershell
docker compose exec php php artisan migrate
docker compose exec php php artisan db:seed
```
Note: DatabaseSeeder already calls RoleScenarioSeeder, then seeds extra schools/participants/interventions.

Option C — Staff Hub Demo Data (recommended for MVP stories)
- Host
```powershell
cd .\php
php artisan migrate:fresh
php artisan db:seed --class='Database\Seeders\StaffHubDemoSeeder'
```
- Docker
```powershell
docker compose exec php php artisan migrate:fresh
docker compose exec php php artisan db:seed --class='Database\Seeders\StaffHubDemoSeeder'
```
What you get:
- Test School with ~20 participants and recent activity within the last 30 days
- Users: admin@odissys.test (GK), staff@odissys.test (staff), gk@odissys.test (GK), practitioner@odissys.test
- Fresh SDQ/SCWS/Resilience/Feedback entries, safeguarding disclosures, and notes
Suitable for: Staff Hub Overview, Participants list, Flagged students (heuristics), Activity feeds, Interventions/Feedback, GK Staff management.

Optional helpers
- Mint Sanctum tokens
```powershell
# Host
php artisan user:token admin@odissys.test
php artisan user:token staff@odissys.test

# Docker
docker compose exec php php artisan user:token admin@odissys.test
docker compose exec php php artisan user:token staff@odissys.test
```
- Toggle Gatekeeper flag for a user on a school
```powershell
# Host
php artisan user:make-gatekeeper staff@odissys.test <SchoolId>
php artisan user:make-gatekeeper staff@odissys.test <SchoolId> --unset

# Docker
docker compose exec php php artisan user:make-gatekeeper staff@odissys.test <SchoolId>
docker compose exec php php artisan user:make-gatekeeper staff@odissys.test <SchoolId> --unset
```
Tip: When you run RoleScenarioSeeder, it prints the Test School ID in the console. If you prefer a one-shot setup with custom email/school, use:
```powershell
# Host
php artisan gk:seed-test --email='admin@admin.org' --password='admin@1234' --school='Test School'

# Docker
docker compose exec php php artisan gk:seed-test --email='admin@admin.org' --password='admin@1234' --school='Test School'
```