<?php


use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PatientAuditController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\RoleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return "
    <h2>Healthcare CRM Backend API</h2>
    <p>Status: <strong style='color:green;'>Running Successfully</strong></p>
    <br>

    <h3>Dashboard Access (Requires Login + Role)</h3>
    <ul>
        <li>Admin → <a href='/admin/dashboard'>/admin/dashboard</a></li>
        <li>CRM Agent → <a href='/crm/dashboard'>/crm/dashboard</a></li>
        <li>Doctor → <a href='/doctor/dashboard'>/doctor/dashboard</a></li>
        <li>Patient → <a href='/patient/dashboard'>/patient/dashboard</a></li>
        <li>Lab Manager → <a href='/lab/dashboard'>/lab/dashboard</a></li>
    </ul>

    <br><hr><br>

    <h3>API Base URL</h3>
    <p>Use POSTMAN for all API operations.</p>
    <code>http://127.0.0.1:8000/api/</code>

    <p>Use <strong>admin@example.com / password</strong> to login and test role-based access.</p>
    ";
});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user',    [AuthController::class, 'me']);

    // Role management (Admin only inside controller)
    Route::post('/users/{user_id}/roles', [RoleController::class, 'assignRoles']);

    // Patients
    Route::post('/patients', [PatientController::class, 'store']);
    Route::get('/patients',  [PatientController::class, 'index']);
    Route::get('/patients/{patient_id}', [PatientController::class, 'show']);
    Route::put('/patients/{patient_id}', [PatientController::class, 'update']);
    Route::patch('/patients/{patient_id}', [PatientController::class, 'update']);
    Route::delete('/patients/{patient_id}', [PatientController::class, 'destroy']);

    // Patient audits
    Route::get('/patients/{patient_id}/audits', [PatientAuditController::class, 'index']);

    // Appointments
    Route::post('/appointments', [AppointmentController::class, 'store']);
    Route::get('/appointments',  [AppointmentController::class, 'index']);
    Route::get('/appointments/{id}', [AppointmentController::class, 'show']);
    Route::put('/appointments/{id}', [AppointmentController::class, 'update']);
    Route::patch('/appointments/{id}', [AppointmentController::class, 'update']);
    Route::delete('/appointments/{id}', [AppointmentController::class, 'destroy']);

    Route::get('/appointments/patient/{patient_id}', [AppointmentController::class, 'byPatient']);
    Route::get('/appointments/doctor/{doctor_id}',  [AppointmentController::class, 'byDoctor']);
});
