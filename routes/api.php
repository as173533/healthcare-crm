<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PatientAuditController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\RoleController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user',    [AuthController::class, 'me']);

    Route::post('/users/{user_id}/roles', [RoleController::class, 'assignRoles']);

    Route::post('/patients', [PatientController::class, 'store']);
    Route::get('/patients',  [PatientController::class, 'index']);
    Route::get('/patients/{patient_id}', [PatientController::class, 'show']);
    Route::put('/patients/{patient_id}', [PatientController::class, 'update']);
    Route::patch('/patients/{patient_id}', [PatientController::class, 'update']);
    Route::delete('/patients/{patient_id}', [PatientController::class, 'destroy']);

    Route::get('/patients/{patient_id}/audits', [PatientAuditController::class, 'index']);

    Route::post('/appointments', [AppointmentController::class, 'store']);
    Route::get('/appointments',  [AppointmentController::class, 'index']);
    Route::get('/appointments/{id}', [AppointmentController::class, 'show']);
    Route::put('/appointments/{id}', [AppointmentController::class, 'update']);
    Route::patch('/appointments/{id}', [AppointmentController::class, 'update']);
    Route::delete('/appointments/{id}', [AppointmentController::class, 'destroy']);

    Route::get('/appointments/patient/{patient_id}', [AppointmentController::class, 'byPatient']);
    Route::get('/appointments/doctor/{doctor_id}',  [AppointmentController::class, 'byDoctor']);
});
