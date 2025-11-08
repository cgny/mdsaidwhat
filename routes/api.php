<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Webhook\FhirWebhookController;

Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/ingest/note', [NoteController::class, 'ingestApi']);
    Route::post('/fhir/notifications', [FhirWebhookController::class, 'handle']); // FHIR Subscriptions
});

use App\Http\Controllers\Api\v1\{
    HospitalController, DoctorController, PatientController,
    NoteController, SeverityController, SpecialtyController
};

use App\Http\Controllers\Api\v1\Auth\TwoFactorEmailController;

use App\Http\Controllers\Api\v1\User\{
    UserController,ProfileController,EmailController,
    PasswordController,AvatarController,PreferencesController,
    NotificationsController,SessionController,DoctorProfileController
};

Route::prefix('v1')->group(function () {
    Route::apiResource('hospitals', HospitalController::class);
    Route::apiResource('doctors', DoctorController::class);
    Route::apiResource('patients', PatientController::class);
    Route::apiResource('severities', SeverityController::class)->only(['index','store','show','update','destroy']);
    Route::apiResource('specialties', SpecialtyController::class)->only(['index','store','show','update','destroy']);
    Route::apiResource('notes', NoteController::class);
});


Route::prefix('v1')->middleware(['auth:sanctum','2fa.verified'])->group(function () {
    // Me
    Route::get('user', [UserController::class, 'show']);

    // Profile & account
    Route::put('user/profile', [ProfileController::class, 'update']);
    Route::put('user/email',   [EmailController::class, 'update']);
    Route::put('user/password',[PasswordController::class, 'update']);

    // Avatar
    Route::post('user/avatar',    [AvatarController::class, 'store']);
    Route::delete('user/avatar',  [AvatarController::class, 'destroy']);

    // Preferences
    Route::put('user/preferences', [PreferencesController::class, 'update']);

    // Notifications
    Route::get('user/notifications',              [NotificationsController::class, 'index']);
    Route::post('user/notifications/{id}/read',   [NotificationsController::class, 'markRead']);
    Route::delete('user/notifications/{id}',      [NotificationsController::class, 'destroy']);

    // Sessions (optional)
    Route::post('user/sessions/logout-others', [SessionController::class, 'destroyOthers']);

    // Doctor can edit their own card (optional if you map User->Doctor)
    Route::put('user/doctor', [DoctorProfileController::class, 'update']);
});

Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    // 2FA: request & verify (accessible after login, before full access)
    Route::post('auth/2fa/request', [TwoFactorEmailController::class, 'requestCode']);
    Route::post('auth/2fa/verify',  [TwoFactorEmailController::class, 'verify']);


});