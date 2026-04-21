<?php

namespace Modules\Auth\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Auth\Models\Role;
use Modules\Auth\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles
        $roles = [
            [
                'name' => 'admin',
                'display_name' => 'Administrator',
                'description' => 'System administrator with full access',
                'level' => 'admin',
                'is_active' => true,
            ],
            [
                'name' => 'department_manager',
                'display_name' => 'Department Manager',
                'description' => 'Manages department staff and tickets',
                'level' => 'manager',
                'is_active' => true,
            ],
            [
                'name' => 'support_officer',
                'display_name' => 'Support Officer',
                'description' => 'Handles and resolves tickets',
                'level' => 'staff',
                'is_active' => true,
            ],
            [
                'name' => 'staff',
                'display_name' => 'Staff',
                'description' => 'General staff member',
                'level' => 'staff',
                'is_active' => true,
            ],
            [
                'name' => 'student',
                'display_name' => 'Student',
                'description' => 'Student user',
                'level' => 'user',
                'is_active' => true,
            ],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }

        // Create admin user
        $admin = User::create([
            'name' => 'System Administrator',
            'email' => 'admin@ustms.edu',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        $adminRole = Role::where('name', 'admin')->first();
        $admin->roles()->attach($adminRole->id);

        // Create sample users
        $sampleUsers = [
            [
                'name' => 'John Doe',
                'email' => 'john.doe@ustms.edu',
                'password' => Hash::make('password'),
                'role' => 'support_officer',
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane.smith@ustms.edu',
                'password' => Hash::make('password'),
                'role' => 'department_manager',
            ],
            [
                'name' => 'Student User',
                'email' => 'student@ustms.edu',
                'password' => Hash::make('password'),
                'role' => 'student',
            ],
        ];

        foreach ($sampleUsers as $userData) {
            $user = User::create([
                'name' => $userData['name'],
                'email' => $userData['email'],
                'password' => $userData['password'],
                'is_active' => true,
            ]);

            $role = Role::where('name', $userData['role'])->first();
            $user->roles()->attach($role->id);
        }
    }
}
