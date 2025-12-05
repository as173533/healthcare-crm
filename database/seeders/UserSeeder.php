<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin User', 'password' => Hash::make('password')]
        );
        $admin->assignRole('Admin');

        // CRM Agent
        $crm = User::firstOrCreate(
            ['email' => 'crm@example.com'],
            ['name' => 'CRM Agent', 'password' => Hash::make('password')]
        );
        $crm->assignRole('CRM Agent');

        // Doctor
        $doctor = User::firstOrCreate(
            ['email' => 'doctor@example.com'],
            ['name' => 'Doctor User', 'password' => Hash::make('password')]
        );
        $doctor->assignRole('Doctor');

        // Patient
        $patient = User::firstOrCreate(
            ['email' => 'patient@example.com'],
            ['name' => 'Patient User', 'password' => Hash::make('password')]
        );
        $patient->assignRole('Patient');

        // Lab Manager
        $lab = User::firstOrCreate(
            ['email' => 'lab@example.com'],
            ['name' => 'Lab Manager', 'password' => Hash::make('password')]
        );
        $lab->assignRole('Lab Manager');
    }
}
