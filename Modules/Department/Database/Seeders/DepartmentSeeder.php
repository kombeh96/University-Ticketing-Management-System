<?php

namespace Modules\Department\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Department\Models\Department;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            [
                'name' => 'Information Technology',
                'code' => 'IT',
                'description' => 'IT support and services',
                'email' => 'it@ustms.edu',
                'phone' => '+1-555-0100',
                'location' => 'Tech Building, Room 101',
                'is_active' => true,
            ],
            [
                'name' => 'Registry',
                'code' => 'REG',
                'description' => 'Student registration and records',
                'email' => 'registry@ustms.edu',
                'phone' => '+1-555-0101',
                'location' => 'Admin Building, Room 205',
                'is_active' => true,
            ],
            [
                'name' => 'Finance',
                'code' => 'FIN',
                'description' => 'Financial services and billing',
                'email' => 'finance@ustms.edu',
                'phone' => '+1-555-0102',
                'location' => 'Admin Building, Room 150',
                'is_active' => true,
            ],
            [
                'name' => 'Facilities',
                'code' => 'FAC',
                'description' => 'Campus facilities and maintenance',
                'email' => 'facilities@ustms.edu',
                'phone' => '+1-555-0103',
                'location' => 'Maintenance Building',
                'is_active' => true,
            ],
            [
                'name' => 'Library',
                'code' => 'LIB',
                'description' => 'Library services and resources',
                'email' => 'library@ustms.edu',
                'phone' => '+1-555-0104',
                'location' => 'Library Building',
                'is_active' => true,
            ],
        ];

        foreach ($departments as $department) {
            Department::create($department);
        }
    }
}
