<?php
namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientAuditController extends Controller
{
    public function index(Request $request, $patientId)
    {
        $user = $request->user();

        if (! $user || ! $user->hasRole('Admin')) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $patient = Patient::where('patient_id', $patientId)->firstOrFail();

        $audits = $patient->audits()
            ->with('user:id,name,email')
            ->latest()
            ->get();

        return response()->json($audits);
    }
}
