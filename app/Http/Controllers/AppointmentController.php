<?php
namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AppointmentController extends Controller
{
    public function store(Request $request)
    {
        $this->authorizeRole(['Admin', 'CRM Agent']);

        $data = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id'  => 'required|exists:doctors,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required|date_format:H:i',
            'notes' => 'nullable|string',
        ]);

        $exists = Appointment::where('doctor_id', $data['doctor_id'])
            ->where('appointment_date', $data['appointment_date'])
            ->where('appointment_time', $data['appointment_time'])
            ->whereIn('status', ['Scheduled', 'Confirmed'])
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Doctor is not available at this time.'
            ], 422);
        }

        $data['status'] = 'Scheduled';

        $appointment = Appointment::create($data);

        return response()->json($appointment, 201);
    }

    public function index(Request $request)
    {
        $this->authorizeRole(['Admin', 'CRM Agent']);

        $appointments = Appointment::with(['patient', 'doctor'])->paginate(20);

        return response()->json($appointments);
    }

    public function show(Request $request, $id)
    {
        $appointment = Appointment::with(['patient', 'doctor'])->findOrFail($id);
        $user = $request->user();

        if ($user->hasAnyRole(['Admin', 'CRM Agent'])) {
            return response()->json($appointment);
        }

        if ($user->hasRole('Doctor')) {
            $doctor = Doctor::where('user_id', $user->id)->first();
            if ($doctor && $appointment->doctor_id === $doctor->id) {
                return response()->json($appointment);
            }
        }

        if ($user->hasRole('Patient')) {
            $patient = Patient::where('user_id', $user->id)->first();
            if ($patient && $appointment->patient_id === $patient->id) {
                return response()->json($appointment);
            }
        }

        return response()->json(['message' => 'Forbidden'], 403);
    }

    public function update(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);
        $user = $request->user();

        if (! $user->hasAnyRole(['Admin', 'CRM Agent'])) {
            if ($user->hasRole('Doctor')) {
                $doctor = Doctor::where('user_id', $user->id)->first();
                if (! $doctor || $appointment->doctor_id !== $doctor->id) {
                    return response()->json(['message' => 'Forbidden'], 403);
                }
            } else {
                return response()->json(['message' => 'Forbidden'], 403);
            }
        }

        $data = $request->validate([
            'appointment_date' => 'sometimes|required|date',
            'appointment_time' => 'sometimes|required|date_format:H:i',
            'status' => [
                'sometimes','required',
                Rule::in(['Scheduled', 'Confirmed', 'Completed', 'Cancelled', 'No-Show'])
            ],
            'notes' => 'nullable|string',
        ]);

        if (isset($data['appointment_date']) || isset($data['appointment_time'])) {
            $date = $data['appointment_date'] ?? $appointment->appointment_date;
            $time = $data['appointment_time'] ?? $appointment->appointment_time;

            $exists = Appointment::where('doctor_id', $appointment->doctor_id)
                ->where('appointment_date', $date)
                ->where('appointment_time', $time)
                ->where('id', '!=', $appointment->id)
                ->whereIn('status', ['Scheduled', 'Confirmed'])
                ->exists();

            if ($exists) {
                return response()->json([
                    'message' => 'Doctor is not available at this time.'
                ], 422);
            }
        }

        $appointment->update($data);

        return response()->json($appointment);
    }

    public function destroy(Request $request, $id)
    {
        $this->authorizeRole(['Admin', 'CRM Agent']);

        $appointment = Appointment::findOrFail($id);
        $appointment->update(['status' => 'Cancelled']);

        return response()->json(['message' => 'Appointment cancelled']);
    }

    public function byPatient(Request $request, $patientId)
    {
        $patient = Patient::findOrFail($patientId);
        $user = $request->user();

        if ($user->hasAnyRole(['Admin', 'CRM Agent'])) {
            return response()->json(
                $patient->appointments()->with('doctor')->get()
            );
        }

        if ($user->hasRole('Doctor')) {
            $doctor = Doctor::where('user_id', $user->id)->first();
            if (! $doctor) {
                return response()->json(['message' => 'Forbidden'], 403);
            }

            $appointments = $patient->appointments()
                ->where('doctor_id', $doctor->id)
                ->with('doctor')
                ->get();

            return response()->json($appointments);
        }

        if ($user->hasRole('Patient')) {
            $ownPatient = Patient::where('user_id', $user->id)->first();
            if ($ownPatient && $ownPatient->id === $patient->id) {
                return response()->json(
                    $patient->appointments()->with('doctor')->get()
                );
            }
        }

        return response()->json(['message' => 'Forbidden'], 403);
    }

    public function byDoctor(Request $request, $doctorId)
    {
        $doctor = Doctor::findOrFail($doctorId);
        $user = $request->user();

        if ($user->hasAnyRole(['Admin', 'CRM Agent'])) {
            return response()->json(
                $doctor->appointments()->with('patient')->get()
            );
        }

        if ($user->hasRole('Doctor')) {
            $ownDoctor = Doctor::where('user_id', $user->id)->first();
            if ($ownDoctor && $ownDoctor->id === $doctor->id) {
                return response()->json(
                    $doctor->appointments()->with('patient')->get()
                );
            }
        }

        return response()->json(['message' => 'Forbidden'], 403);
    }

    protected function authorizeRole(array $roles): void
    {
        $user = auth()->user();
        if (! $user || ! $user->hasAnyRole($roles)) {
            abort(403, 'Forbidden');
        }
    }
}
