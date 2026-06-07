<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $roleId = DB::table('roles')
                    ->where('name', 'super_admin')
                    ->value('id');

        DB::table('users')->insert([
            'name'       => 'Super Admin',
            'email'      => 'admin@femems.com',
            'phone'      => '9800000000',
            'password'   => Hash::make('Admin@1234'),
            'role_id'    => $roleId,
            'is_active'  => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}