<?php

use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\InterventionController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\ParticipantNoteController;
use App\Http\Controllers\ParticipantReportController;
use App\Http\Controllers\ParticipantSafeguardingDisclosureController;
use App\Http\Controllers\QuestionnaireController;
use App\Http\Controllers\Questionnaires\ParticipantFeedbackController;
use App\Http\Controllers\Questionnaires\ResilienceController;
use App\Http\Controllers\Questionnaires\ScwsController;
use App\Http\Controllers\Questionnaires\SdqController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\TermReportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

require __DIR__.'/auth.php';

Route::get('password-reset', [PasswordResetLinkController::class, 'create'])->name('password-reset');
Route::post('password-reset', [PasswordResetLinkController::class, 'store'])->name('password-reset.send');

Route::middleware('auth')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::resource('users', UserController::class);
    Route::post('users/{user}/password-reset', [UserController::class, 'createPasswordReset'])
        ->name('users.password-reset');
    Route::get('users/{user}/password-change', [UserController::class, 'showChangePassword'])
        ->name('users.show-change-password');
    Route::post('users/{user}/password-change', [UserController::class, 'changePassword'])
        ->name('users.change-password');

    Route::resource('interventions', InterventionController::class);
    Route::post('interventions/{intervention}/logo', [InterventionController::class, 'storeLogo'])
        ->name('interventions.store-logo');
    Route::get('interventions/{intervention}/logo', [InterventionController::class, 'destroyLogo'])
        ->name('interventions.destroy-logo');
    Route::resource('schools', SchoolController::class);
    Route::post('schools/{school}/logo', [SchoolController::class, 'storeLogo'])
        ->name('schools.store-logo');

    Route::prefix('schools/{school}/reports')
        ->scopeBindings()
        ->as('schools.reports.')
        ->group(function () {
            Route::get('create', [TermReportController::class, 'create'])->name('create');
            Route::get('{report}', [TermReportController::class, 'show'])->name('show');
            Route::post('', [TermReportController::class, 'store'])->name('store');
            Route::get('{report}/edit', [TermReportController::class, 'edit'])->name('edit');
            Route::patch('{report}', [TermReportController::class, 'update'])->name('update');
            Route::delete('{report}', [TermReportController::class, 'destroy'])->name('destroy');
        });

    Route::get('schools/{school}/logo', [SchoolController::class, 'destroyLogo'])
        ->name('schools.destroy-logo');
    Route::resource('participants', ParticipantController::class);

    Route::prefix('participants/{participant}/notes')
        ->scopeBindings()
        ->as('participants.notes.')
        ->group(function () {
            Route::get('create', [ParticipantNoteController::class, 'create'])->name('create');
            Route::post('', [ParticipantNoteController::class, 'store'])->name('store');
            Route::get('{note}/edit', [ParticipantNoteController::class, 'edit'])->name('edit');
            Route::patch('{note}', [ParticipantNoteController::class, 'update'])->name('update');
            Route::get('{note}/history', [ParticipantNoteController::class, 'history'])->name('history');
        });

    Route::prefix('participants/{participant}/reports')
        ->scopeBindings()
        ->as('participants.reports.')
        ->group(function () {
            Route::get('create', [ParticipantReportController::class, 'create'])->name('create');
            Route::get('graph', [ParticipantReportController::class, 'graph'])->name('graph');
            Route::get('{report}', [ParticipantReportController::class, 'show'])->name('show');
            Route::post('', [ParticipantReportController::class, 'store'])->name('store');
            Route::get('{report}/edit', [ParticipantReportController::class, 'edit'])->name('edit');
            Route::patch('{report}', [ParticipantReportController::class, 'update'])->name('update');
        });

    Route::prefix('participants/{participant}/safeguarding-disclosures')
        ->scopeBindings()
        ->as('participants.safeguarding-disclosures.')
        ->group(function () {
            Route::get('create', [ParticipantSafeguardingDisclosureController::class, 'create'])->name('create');
            Route::get('graph', [ParticipantSafeguardingDisclosureController::class, 'graph'])->name('graph');
            Route::get('{safeguardingDisclosure}', [ParticipantSafeguardingDisclosureController::class, 'show'])->name('show');
            Route::post('', [ParticipantSafeguardingDisclosureController::class, 'store'])->name('store');
            Route::get('{safeguardingDisclosure}/edit', [ParticipantSafeguardingDisclosureController::class, 'edit'])->name('edit');
            Route::patch('{safeguardingDisclosure}', [ParticipantSafeguardingDisclosureController::class, 'update'])->name('update');
        });

    Route::prefix('scws-questionnaires/import')
        ->as('scws-questionnaires.import.')
        ->group(function () {
            Route::get('', [ImportController::class, 'createScwsImport'])->name('create');
            Route::post('', [ImportController::class, 'storeScwsImport'])->name('store');
            Route::get('{import}', [ImportController::class, 'showScwsImport'])->name('show');
        });

    Route::get('scws-questionnaires/export', [ExportController::class, 'scws'])
        ->name('export.scws');

    Route::get('sdq-questionnaires/export', [ExportController::class, 'sdq'])
        ->name('export.sdq');

    Route::resource('questionnaires', QuestionnaireController::class)
        ->parameter('questionnaires', 'questionnaire');

    Route::resource('scws-questionnaires', ScwsController::class)
        ->parameter('scws-questionnaires', 'questionnaire');

    Route::resource('sdq-questionnaires', SdqController::class)
        ->parameter('sdq-questionnaires', 'questionnaire');

    Route::resource('resilience-questionnaires', ResilienceController::class)
        ->parameter('resilience-questionnaires', 'questionnaire');

    Route::resource('participant-feedback', ParticipantFeedbackController::class)
        ->parameter('participant-feedback', 'feedback');

    Route::get('reports', [ParticipantReportController::class, 'index'])
        ->name('reports.index');

    Route::get('disclosures', [ParticipantSafeguardingDisclosureController::class, 'index'])
        ->name('disclosures.index');
});
