<?php
namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PatientController extends Controller
{
    public function store(Request $request)
    {
        $this->authorizeRole(['Admin', 'CRM Agent']);

        $data = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'gender'    => ['required', Rule::in(['Male', 'Female', 'Other'])],
            'phone_number' => 'required|string|max:20|unique:patients,phone_number',
            'email'     => 'nullable|email|unique:patients,email',
            'address'   => 'nullable|string',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'insurance_details' => 'nullable|array',
        ]);

        $patient = Patient::create($data);

        return response()->json($patient, 201);
    }

    public function index(Request $request)
    {
        $this->authorizeRole(['Admin', 'CRM Agent']);

        $query = Patient::query();

        if ($request->filled('first_name')) {
            $query->where('first_name', 'like', '%' . $request->first_name . '%');
        }
        if ($request->filled('last_name')) {
            $query->where('last_name', 'like', '%' . $request->last_name . '%');
        }
        if ($request->filled('phone_number')) {
            $query->where('phone_number', 'like', '%' . $request->phone_number . '%');
        }

        return response()->json($query->paginate(20));
    }

    public function show(Request $request, $patientId)
    {
        $patient = Patient::where('patient_id', $patientId)->firstOrFail();

        $user = $request->user();

        if ($user->hasAnyRole(['Admin', 'CRM Agent', 'Doctor'])) {
            return response()->json($patient);
        }

        if ($user->hasRole('Patient') && $patient->user_id === $user->id) {
            return response()->json($patient);
        }

        return response()->json(['message' => 'Forbidden'], 403);
    }

    public function update(Request $request, $patientId)
    {
        $this->authorizeRole(['Admin', 'CRM Agent']);

        $patient = Patient::where('patient_id', $patientId)->firstOrFail();

        $data = $request->validate([
            'first_name' => 'sometimes|required|string|max:255',
            'last_name'  => 'sometimes|required|string|max:255',
            'date_of_birth' => 'sometimes|required|date',
            'gender'    => ['sometimes','required', Rule::in(['Male', 'Female', 'Other'])],
            'phone_number' => [
                'sometimes','required','string','max:20',
                Rule::unique('patients', 'phone_number')->ignore($patient->id)
            ],
            'email'     => [
                'sometimes','nullable','email',
                Rule::unique('patients', 'email')->ignore($patient->id)
            ],
            'address'   => 'nullable|string',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'insurance_details' => 'nullable|array',
        ]);

        $patient->update($data);

        return response()->json($patient);
    }

    public function destroy(Request $request, $patientId)
    {
        $this->authorizeRole(['Admin']);

        $patient = Patient::where('patient_id', $patientId)->firstOrFail();
        $patient->delete();

        return response()->json(['message' => 'Patient deleted']);
    }

    protected function authorizeRole(array $roles): void
    {
        $user = auth()->user();
        if (! $user || ! $user->hasAnyRole($roles)) {
            abort(403, 'Forbidden');
        }
    }
}
