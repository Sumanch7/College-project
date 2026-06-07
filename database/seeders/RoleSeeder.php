<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'super_admin',      'display_name' => 'Super Admin'],
            ['name' => 'clinic_admin',     'display_name' => 'Clinic Admin'],
            ['name' => 'doctor',           'display_name' => 'Doctor'],
            ['name' => 'lab_technician',   'display_name' => 'Lab Technician'],
            ['name' => 'xray_technician',  'display_name' => 'X-Ray Technician'],
            ['name' => 'manpower_agency',  'display_name' => 'Manpower Agency'],
            ['name' => 'patient',          'display_name' => 'Patient'],
        ];

        DB::table('roles')->insert($roles);
    }
}