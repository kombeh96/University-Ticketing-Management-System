<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Department\Models\Department;

class DepartmentSeeder extends Seeder
{
    public function run()
    {
        $departments = [
            [
                'name' => 'IT Support',
                'code' => 'IT',
                'description' => 'Information Technology Support Services',
                'email' => 'it.support@ustms.edu.gm',
                'phone' => '+220 123-4567',
                'location' => 'Building A, Room 101',
                'is_active' => true,
            ],
            [
                'name' => 'Human Resources',
                'code' => 'HR',
                'description' => 'Human Resources Department',
                'email' => 'hr@ustms.edu.gm',
                'phone' => '+220 234-5678',
                'location' => 'Building B, Room 201',
                'is_active' => true,
            ],
            [
                'name' => 'Computer Science',
                'code' => 'CS',
                'description' => 'Computer Science Department',
                'email' => 'cs@ustms.edu.gm',
                'phone' => '+220 345-6789',
                'location' => 'Building C, Room 301',
                'is_active' => true,
            ],
            [
                'name' => 'Business Administration',
                'code' => 'BA',
                'description' => 'Business Administration Department',
                'email' => 'ba@ustms.edu.gm',
                'phone' => '+220 456-7890',
                'location' => 'Building D, Room 401',
                'is_active' => true,
            ],
            [
                'name' => 'Administration',
                'code' => 'ADM',
                'description' => 'General Administration',
                'email' => 'admin@ustms.edu.gm',
                'phone' => '+220 567-8901',
                'location' => 'Main Building, Room 501',
                'is_active' => true,
            ],
            [
                'name' => 'Student Affairs',
                'code' => 'SA',
                'description' => 'Student Services and Affairs',
                'email' => 'student.affairs@ustms.edu.gm',
                'phone' => '+220 678-9012',
                'location' => 'Student Center, Room 201',
                'is_active' => true,
            ],
            [
                'name' => 'Procurement',
                'code' => 'PUR',
                'description' => 'Procurement and Purchasing Services',
                'email' => 'procurement@ustms.edu.gm',
                'phone' => '+220 789-0123',
                'location' => 'Administration Building, Room 301',
                'is_active' => true,
            ],
            [
                'name' => 'Relations',
                'code' => 'REL',
                'description' => 'Public Relations and Communications',
                'email' => 'relations@ustms.edu.gm',
                'phone' => '+220 345-6789',
                'location' => 'Administration Building, Room 201',
                'is_active' => true,
            ],
            [
                'name' => 'Audit',
                'code' => 'AUD',
                'description' => 'Internal Audit and Compliance',
                'email' => 'audit@ustms.edu.gm',
                'phone' => '+220 456-7890',
                'location' => 'Administration Building, Room 401',
                'is_active' => true,
            ],
            [
                'name' => 'Records',
                'code' => 'REC',
                'description' => 'Student Records and Archives',
                'email' => 'records@ustms.edu.gm',
                'phone' => '+220 567-8901',
                'location' => 'Academic Building, Room 101',
                'is_active' => true,
            ],
            [
                'name' => 'Transcript',
                'code' => 'TRN',
                'description' => 'Academic Transcript Services',
                'email' => 'transcript@ustms.edu.gm',
                'phone' => '+220 678-9012',
                'location' => 'Academic Building, Room 102',
                'is_active' => true,
            ],
            [
                'name' => 'Office of Admissions & Financial Aid',
                'code' => 'AFA',
                'description' => 'Admissions and Financial Aid Services',
                'email' => 'admissions.financialaid@ustms.edu.gm',
                'phone' => '+220 789-0124',
                'location' => 'Administration Building, Room 105',
                'is_active' => true,
            ],
        ];

        foreach ($departments as $dept) {
            Department::firstOrCreate(['code' => $dept['code']], $dept);
        }
    }
}
