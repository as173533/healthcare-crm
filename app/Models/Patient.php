<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\PatientAudit;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'first_name',
        'last_name',
        'date_of_birth',
        'gender',
        'phone_number',
        'email',
        'address',
        'emergency_contact_name',
        'emergency_contact_phone',
        'insurance_details',
        'user_id',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'insurance_details' => 'array',
    ];

    
    protected static function booted()
    {
        static::creating(function (Patient $patient) {
            if (empty($patient->patient_id)) {
                $patient->patient_id = 'PAT-' . strtoupper(Str::random(8));
            }
        });

        static::created(function (Patient $patient) {
            self::logAudit($patient, 'created', [], $patient->getAttributes());
        });

        static::updating(function (Patient $patient) {
            $original = $patient->getOriginal();
            $changes = $patient->getDirty();
            self::logAudit($patient, 'updated', $original, array_merge($original, $changes));
        });

        static::deleted(function (Patient $patient) {
            self::logAudit($patient, 'deleted', $patient->getOriginal(), []);
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
    public function audits()
    {
        return $this->hasMany(\App\Models\PatientAudit::class);
    }

    

    protected static function logAudit(Patient $patient, string $action, array $old, array $new): void
    {
        $user = Auth::user();

        PatientAudit::create([
            'user_id' => $user?->id,
            'patient_id' => $patient->id,
            'action' => $action,
            'old_values' => $old ?: null,
            'new_values' => $new ?: null,
            'ip_address' => request()?->ip(),
        ]);
    }
}
