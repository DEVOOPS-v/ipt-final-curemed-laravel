<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Service;
use App\Models\Appointment;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create 10 doctors
        Doctor::factory(10)->create();

        // Create 20 patients
        Patient::factory(20)->create();

        // Create 10 services
        Service::factory(10)->create();

        // Create 30 appointments
        Appointment::factory(30)->create();
    }
}