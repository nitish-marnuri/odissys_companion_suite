<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompanionApis\UserApiController;
use App\Http\Controllers\CompanionApis\Auth\LoginApiController;
use App\Http\Controllers\CompanionApis\Auth\RegisterApiController;
use App\Http\Controllers\CompanionApis\Auth\PasswordResetController;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;
use App\Http\Controllers\CompanionApis\SchoolApiController;
use App\Http\Controllers\CompanionApis\SchoolUserApiController;
use App\Http\Controllers\CompanionApis\ParticipantApiController;
// Endpoints for Questionnaire data :)
use App\Http\Controllers\CompanionApis\Questionnaires\SdqApiController;
use App\Http\Controllers\CompanionApis\Questionnaires\ScwsApiController;
use App\Http\Controllers\CompanionApis\Questionnaires\ResilienceApiController;
use App\Http\Controllers\CompanionApis\Questionnaires\ParticipantFeedbackApiController;
use App\Http\Controllers\CompanionApis\Gatekeeper\GatekeeperPingController; 
use App\Http\Controllers\CompanionApis\Hub\HubPingController;
use App\Http\Controllers\CompanionApis\Hub\HubFlagsController;
use App\Http\Controllers\CompanionApis\Hub\HubOverviewController;
use App\Http\Controllers\CompanionApis\Hub\HubSafeguardingController;
use App\Http\Controllers\CompanionApis\Hub\HubInterventionsController;
use App\Http\Controllers\CompanionApis\Hub\HubReportsController;
use App\Http\Controllers\CompanionApis\Gatekeeper\GatekeeperSettingsController;
use App\Http\Controllers\CompanionApis\Gatekeeper\GatekeeperStaffController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/users', [UserApiController::class, 'index']);
    Route::get('/users/{id}', [UserApiController::class, 'show']);
    Route::post('/users', [UserApiController::class, 'store']);
    Route::delete('/users/{id}', [UserApiController::class, 'destroy']);
    Route::get('/me', [UserApiController::class, 'me']);
    Route::get('/me/all', [UserApiController::class, 'fullUser']);
    Route::get('/users-by-role', [UserApiController::class, 'getUsersByRole']);

    //School routes

  
    Route::post('/schools', [SchoolApiController::class, 'store']);
    Route::delete('/schools/{id}', [SchoolApiController::class, 'destroy']);

    // School-User pivot routes
    Route::prefix('school-users')->group(function () {
        Route::get('/school/{schoolId}', [SchoolUserApiController::class, 'index']);   // List all users for school
        Route::post('/', [SchoolUserApiController::class, 'store']);                   // Attach user to school
        Route::get('/{id}', [SchoolUserApiController::class, 'show']);                 // Get single pivot record
        Route::put('/{id}', [SchoolUserApiController::class, 'update']);               // Update pivot record
        Route::delete('/{id}', [SchoolUserApiController::class, 'destroy']);           // Remove user from school
    });

    // Participant api routes
    Route::get('/participants', [ParticipantApiController::class, 'index']);
    Route::get('/participants/{id}', [ParticipantApiController::class, 'show']);
    Route::post('/participants', [ParticipantApiController::class, 'store']);
    Route::put('/participants/{id}', [ParticipantApiController::class, 'update']);
    Route::delete('/participants/{id}', [ParticipantApiController::class, 'destroy']);
});
  Route::get('/schools/{id}', [SchoolApiController::class, 'show']);
    Route::get('/schools', [SchoolApiController::class, 'index']);
Route::post('/login', [LoginApiController::class, 'login']);

Route::middleware('auth:sanctum')->post('/logout', [LoginApiController::class, 'logout']);


Route::post('/reset-password', [PasswordResetController::class, 'reset']);
Route::post('/forgot-password', [PasswordResetController::class, 'forgot']);

Route::post('/register', [RegisterApiController::class, 'register']);

/*
*
* Endpoints relating to Questionnaire data, includes:
* 1) SCWS Questionnaire
* 2) SDQ Questionnaire
* 3) Resilience Questionnaire
* 4) Participant Feedback
*
*/


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/scws-questionnaires', [ScwsApiController::class, 'index']);
    Route::get('/scws-questionnaires/{id}', [ScwsApiController::class, 'show']);
    Route::get('/scws-completion-stats', [ScwsApiController::class, 'completionStats']);
    Route::get('/schools/{schoolId}/scws-completion-rate', [ScwsApiController::class, 'schoolCompletionRate']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/sdq-questionnaires', [SdqApiController::class, 'index']);
    Route::get('/sdq-questionnaires/{id}', [SdqApiController::class, 'show']);
    Route::get('/sdq-completion-stats', [SdqApiController::class, 'completionStats']);
    Route::get('/schools/{schoolId}/sdq-completion-rate', [SdqApiController::class, 'schoolCompletionRate']);
});


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/resilience-questionnaires', [ResilienceApiController::class, 'index']);
    Route::get('/resilience-questionnaires/{id}', [ResilienceApiController::class, 'show']);
    Route::get('/resilience-completion-stats', [ResilienceApiController::class, 'completionStats']);
    Route::get('/schools/{schoolId}/resilience-completion-rate', [ResilienceApiController::class, 'schoolCompletionRate']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/participant-feedback-questionnaires', [ParticipantFeedbackApiController::class, 'index']);
    Route::get('/participant-feedback-questionnaires/{id}', [ParticipantFeedbackApiController::class, 'show']);
    Route::get('/participant-feedback-completion-stats', [ParticipantFeedbackApiController::class, 'completionStats']);
    Route::get('/schools/{schoolId}/participant-feedback-completion-rate', [ParticipantFeedbackApiController::class, 'schoolCompletionRate']);
});

// Staff Hub namespace (outer shell) - canonical structure
Route::middleware(['auth:sanctum', 'throttle:1000,1'])->prefix('staff-hub')->group(function () {
    Route::get('/ping', [HubPingController::class, 'ping']);
    Route::get('/overview', [HubOverviewController::class, 'overview']);
    Route::get('/schools/{schoolId}/participants/simple', [HubOverviewController::class, 'participantsQuickList']);
    Route::get('/schools/{schoolId}/participants/flags', [HubFlagsController::class, 'flaggedParticipants']);
    Route::get('/schools/{schoolId}/safeguarding/recent', [HubSafeguardingController::class, 'recentDisclosures']);
    Route::get('/safeguarding/disclosures/{id}', [HubSafeguardingController::class, 'showDisclosure']);
    Route::get('/schools/{schoolId}/interventions/summary', [HubInterventionsController::class, 'summary']);
    Route::get('/schools/{schoolId}/reports/recent', [HubReportsController::class, 'recent']);
    Route::get('/reports/{id}', [HubReportsController::class, 'show']);

    // Inner Gatekeeper namespace nested under staff-hub
    Route::middleware('gatekeeper')->prefix('gatekeeper')->group(function () {
        Route::get('/ping', [GatekeeperPingController::class, 'ping']);
    Route::get('/schools/{schoolId}/settings', [GatekeeperSettingsController::class, 'show']);
    Route::put('/schools/{schoolId}/settings', [GatekeeperSettingsController::class, 'update']);

    // Gatekeeper staff management (scoped to gatekeeper's school)
    Route::get('/staff', [GatekeeperStaffController::class, 'index']);
    Route::post('/staff/add', [GatekeeperStaffController::class, 'add']);
    Route::put('/staff/{userId}/edit', [GatekeeperStaffController::class, 'edit']);
    Route::post('/staff/{userId}/toggle-status', [GatekeeperStaffController::class, 'toggleStatus']);
    Route::get('/staff/audit-log', [GatekeeperStaffController::class, 'auditLog']);
    });
});
