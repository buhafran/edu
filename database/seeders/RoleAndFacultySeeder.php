<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Faculty;
use App\Models\User;
use Illuminate\Database\Seeder;

class RoleAndFacultySeeder extends Seeder
{
    public function run(): void
    {
        $science = Faculty::firstOrCreate(['code' => 'SITC'], ['name' => 'School of Computing']);
        $arts = Faculty::firstOrCreate(['code' => 'SCI'], ['name' => 'School of Arts & Sci']);

        Department::firstOrCreate(['code' => 'CSC'], ['faculty_id' => $science->id, 'name' => 'Computer Science']);
        Department::firstOrCreate(['code' => 'ISS'], ['faculty_id' => $science->id, 'name' => 'Information Systems']);

        User::firstOrCreate(
            ['email' => 'admin@portal.test'],
            [
                'first_name' => 'System',
                'last_name' => 'Admin',
                'phone' => '08000000000',
                'password' => 'password123',
                'role' => 'admin',
                'status' => 'active',
            ]
        );
    }
}