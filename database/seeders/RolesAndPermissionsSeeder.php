<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;
use App\Models\User;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        // Create Permissions
        $permissions = [
            ['name' => 'dashboard.view', 'display_name' => 'View Dashboard', 'description' => 'View the main dashboard'],
            ['name' => 'tickets.view', 'display_name' => 'View Tickets', 'description' => 'View ticket list'],
            ['name' => 'tickets.create', 'display_name' => 'Create Tickets', 'description' => 'Create new tickets'],
            ['name' => 'tickets.edit', 'display_name' => 'Edit Tickets', 'description' => 'Edit existing tickets'],
            ['name' => 'tickets.delete', 'display_name' => 'Delete Tickets', 'description' => 'Delete tickets'],
            ['name' => 'tickets.assign', 'display_name' => 'Assign Tickets', 'description' => 'Assign tickets to users'],
            ['name' => 'tickets.all', 'display_name' => 'View All Tickets', 'description' => 'View all tickets regardless of assignment'],
            ['name' => 'tickets.manage', 'display_name' => 'Manage Tickets', 'description' => 'Full ticket management permissions'],
            ['name' => 'sla.view', 'display_name' => 'View SLA Dashboard', 'description' => 'View SLA dashboard and metrics'],
            ['name' => 'sla.reports', 'display_name' => 'View SLA Reports', 'description' => 'View SLA reports and analytics'],
            ['name' => 'sla.export', 'display_name' => 'Export SLA Reports', 'description' => 'Export SLA data to CSV'],
            ['name' => 'analytics.view', 'display_name' => 'View Analytics', 'description' => 'View analytics dashboard and metrics'],
            ['name' => 'analytics.reports', 'display_name' => 'Analytics Reports', 'description' => 'Generate analytics reports'],
            ['name' => 'users.view', 'display_name' => 'View Users', 'description' => 'View user list'],
            ['name' => 'users.create', 'display_name' => 'Create Users', 'description' => 'Create new users'],
            ['name' => 'users.edit', 'display_name' => 'Edit Users', 'description' => 'Edit existing users'],
            ['name' => 'users.delete', 'display_name' => 'Delete Users', 'description' => 'Delete users'],
            ['name' => 'roles.view', 'display_name' => 'View Roles', 'description' => 'View role list'],
            ['name' => 'roles.create', 'display_name' => 'Create Roles', 'description' => 'Create new roles'],
            ['name' => 'roles.edit', 'display_name' => 'Edit Roles', 'description' => 'Edit existing roles'],
            ['name' => 'audit.view', 'display_name' => 'View Audit Logs', 'description' => 'View system audit logs'],
            ['name' => 'roles.delete', 'display_name' => 'Delete Roles', 'description' => 'Delete roles'],
            ['name' => 'departments.view', 'display_name' => 'View Departments', 'description' => 'View department list'],
            ['name' => 'departments.manage', 'display_name' => 'Manage Departments', 'description' => 'Manage department settings'],
            ['name' => 'system.settings', 'display_name' => 'System Settings', 'description' => 'Access system settings'],
            ['name' => 'system.audit', 'display_name' => 'View Audit Logs', 'description' => 'View system audit logs'],
            ['name' => 'system.reports', 'display_name' => 'View Reports', 'description' => 'View system reports'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate($permission);
        }

        // Create Roles
        $roles = [
            [
                'name' => 'super_admin',
                'display_name' => 'Super Admin',
                'description' => 'System administrator with full access',
                'permissions' => '*' // All permissions
            ],
            [
                'name' => 'admin',
                'display_name' => 'Administrator',
                'description' => 'Administrative access to most system features',
                'permissions' => [
                    'dashboard.view', 'tickets.view', 'tickets.create', 'tickets.edit', 
                    'tickets.delete', 'tickets.assign', 'tickets.all', 'tickets.manage',
                    'users.view', 'users.create', 'users.edit', 'users.delete', 'departments.view', 
                    'departments.manage', 'system.reports', 'sla.view', 'sla.reports', 'sla.export',
                    'analytics.view', 'analytics.reports'
                ]
            ],
            [
                'name' => 'manager',
                'display_name' => 'Manager',
                'description' => 'Department manager with team management',
                'permissions' => [
                    'dashboard.view', 'tickets.view', 'tickets.create', 'tickets.edit', 
                    'tickets.assign', 'users.view', 'departments.view', 'departments.manage', 'system.reports'
                ]
            ],
            [
                'name' => 'agent',
                'display_name' => 'Support Agent',
                'description' => 'Support agent with ticket management',
                'permissions' => [
                    'dashboard.view', 'tickets.view', 'tickets.create', 'tickets.edit', 'departments.view'
                ]
            ],
            [
                'name' => 'user',
                'display_name' => 'Regular User',
                'description' => 'Basic user with ticket creation only',
                'permissions' => [
                    'dashboard.view', 'tickets.view', 'tickets.create'
                ]
            ],
        ];

        foreach ($roles as $roleData) {
            $role = Role::firstOrCreate([
                'name' => $roleData['name']
            ], [
                'display_name' => $roleData['display_name'],
                'description' => $roleData['description']
            ]);

            // Assign permissions to role
            if ($roleData['permissions'] === '*') {
                // Super Admin gets all permissions
                $allPermissions = Permission::all();
                $role->permissions()->sync($allPermissions->pluck('id'));
            } else {
                // Other roles get specific permissions
                $permissionIds = [];
                foreach ($roleData['permissions'] as $permissionName) {
                    $permission = Permission::where('name', $permissionName)->first();
                    if ($permission) {
                        $permissionIds[] = $permission->id;
                    }
                }
                $role->permissions()->sync($permissionIds);
            }
        }

        // Create Super Admin user if it doesn't exist
        $superAdmin = User::firstOrCreate([
            'email' => 'superadmin@ustms.com'
        ], [
            'name' => 'Super Admin',
            'password' => bcrypt('password123')
        ]);

        $superAdminRole = Role::where('name', 'super_admin')->first();
        $superAdmin->roles()->sync([$superAdminRole->id]);

        // Create a regular admin user
        $admin = User::firstOrCreate([
            'email' => 'admin@ustms.com'
        ], [
            'name' => 'System Administrator',
            'password' => bcrypt('password123')
        ]);

        $adminRole = Role::where('name', 'admin')->first();
        $admin->roles()->sync([$adminRole->id]);

        // Create a manager user
        $manager = User::firstOrCreate([
            'email' => 'manager@ustms.com'
        ], [
            'name' => 'Department Manager',
            'password' => bcrypt('password123')
        ]);

        $managerRole = Role::where('name', 'manager')->first();
        $manager->roles()->sync([$managerRole->id]);

        // Create sample users with different user types
        $this->createSampleUsers();
    }

    private function createSampleUsers()
    {
        // Create Student users
        $student1 = User::firstOrCreate([
            'email' => 'student1@ustms.edu.gm'
        ], [
            'name' => 'John Student',
            'password' => bcrypt('password123'),
            'user_type' => 'student',
            'student_id' => 'STD2024001',
            'department' => 'Computer Science',
            'phone' => '+220 123-4567',
            'is_active' => true,
        ]);

        $student2 = User::firstOrCreate([
            'email' => 'student2@ustms.edu.gm'
        ], [
            'name' => 'Mary Student',
            'password' => bcrypt('password123'),
            'user_type' => 'student',
            'student_id' => 'STD2024002',
            'department' => 'Business Administration',
            'phone' => '+220 234-5678',
            'is_active' => true,
        ]);

        // Create Staff users
        $staff1 = User::firstOrCreate([
            'email' => 'staff1@ustms.edu.gm'
        ], [
            'name' => 'Ahmad Staff',
            'password' => bcrypt('password123'),
            'user_type' => 'staff',
            'employee_id' => 'EMP2024001',
            'department' => 'IT Support',
            'position' => 'IT Support Officer',
            'hire_date' => '2022-01-15',
            'employment_status' => 'active',
            'phone' => '+220 345-6789',
            'is_active' => true,
        ]);

        $staff2 = User::firstOrCreate([
            'email' => 'staff2@ustms.edu.gm'
        ], [
            'name' => 'Fatou Staff',
            'password' => bcrypt('password123'),
            'user_type' => 'staff',
            'employee_id' => 'EMP2024002',
            'department' => 'Human Resources',
            'position' => 'HR Officer',
            'hire_date' => '2021-06-01',
            'employment_status' => 'active',
            'phone' => '+220 456-7890',
            'is_active' => true,
        ]);

        // Create Faculty users
        $faculty1 = User::firstOrCreate([
            'email' => 'faculty1@ustms.edu.gm'
        ], [
            'name' => 'Dr. Bakary Faculty',
            'password' => bcrypt('password123'),
            'user_type' => 'faculty',
            'employee_id' => 'FAC2024001',
            'department' => 'Computer Science',
            'position' => 'Senior Lecturer',
            'hire_date' => '2019-08-20',
            'employment_status' => 'active',
            'phone' => '+220 567-8901',
            'is_active' => true,
        ]);

        $faculty2 = User::firstOrCreate([
            'email' => 'faculty2@ustms.edu.gm'
        ], [
            'name' => 'Prof. Aminata Faculty',
            'password' => bcrypt('password123'),
            'user_type' => 'faculty',
            'employee_id' => 'FAC2024002',
            'department' => 'Business Administration',
            'position' => 'Department Head',
            'hire_date' => '2018-03-10',
            'employment_status' => 'active',
            'phone' => '+220 678-9012',
            'is_active' => true,
        ]);

        // Create Director user
        $director = User::firstOrCreate([
            'email' => 'director@ustms.edu.gm'
        ], [
            'name' => 'Mr. Ousman Director',
            'password' => bcrypt('password123'),
            'user_type' => 'director',
            'employee_id' => 'DIR2024001',
            'department' => 'IT Department',
            'position' => 'Director of IT Services',
            'hire_date' => '2015-01-05',
            'employment_status' => 'active',
            'phone' => '+220 789-0123',
            'is_active' => true,
        ]);

        // Create Administration Director
        $adminDirector = User::firstOrCreate([
            'email' => 'admin.director@ustms.edu.gm'
        ], [
            'name' => 'Mrs. Aisha Admin',
            'password' => bcrypt('password123'),
            'user_type' => 'director',
            'employee_id' => 'DIR2024002',
            'department' => 'Administration',
            'position' => 'Director of Administration',
            'hire_date' => '2014-03-15',
            'employment_status' => 'active',
            'phone' => '+220 890-1234',
            'is_active' => true,
        ]);

        // Create HR Director
        $hrDirector = User::firstOrCreate([
            'email' => 'hr.director@ustms.edu.gm'
        ], [
            'name' => 'Mrs. Fatou HR Director',
            'password' => bcrypt('password123'),
            'user_type' => 'director',
            'employee_id' => 'DIR2024003',
            'department' => 'Human Resources',
            'position' => 'Director of Human Resources',
            'hire_date' => '2016-06-20',
            'employment_status' => 'active',
            'phone' => '+220 345-6789',
            'is_active' => true,
        ]);

        // Create Computer Science Director
        $csDirector = User::firstOrCreate([
            'email' => 'cs.director@ustms.edu.gm'
        ], [
            'name' => 'Dr. Alieu CS Director',
            'password' => bcrypt('password123'),
            'user_type' => 'director',
            'employee_id' => 'DIR2024004',
            'department' => 'Computer Science',
            'position' => 'Director of Computer Science',
            'hire_date' => '2017-09-10',
            'employment_status' => 'active',
            'phone' => '+220 456-7890',
            'is_active' => true,
        ]);

        // Create Business Administration Director
        $baDirector = User::firstOrCreate([
            'email' => 'ba.director@ustms.edu.gm'
        ], [
            'name' => 'Mr. Lamin BA Director',
            'password' => bcrypt('password123'),
            'user_type' => 'director',
            'employee_id' => 'DIR2024005',
            'department' => 'Business Administration',
            'position' => 'Director of Business Administration',
            'hire_date' => '2018-03-10',
            'employment_status' => 'active',
            'phone' => '+220 567-8901',
            'is_active' => true,
        ]);

        // Create Staff Members for Each Department
        // IT Support Staff
        $itStaff1 = User::firstOrCreate([
            'email' => 'it.staff1@ustms.edu.gm'
        ], [
            'name' => 'Mr. Omar IT Support',
            'password' => bcrypt('password123'),
            'user_type' => 'staff',
            'employee_id' => 'IT2024001',
            'department' => 'IT Department',
            'position' => 'IT Support Specialist',
            'hire_date' => '2019-01-15',
            'employment_status' => 'active',
            'phone' => '+220 123-4568',
            'is_active' => true,
        ]);

        // Human Resources Staff
        $hrStaff1 = User::firstOrCreate([
            'email' => 'hr.staff1@ustms.edu.gm'
        ], [
            'name' => 'Ms. Mariam HR Assistant',
            'password' => bcrypt('password123'),
            'user_type' => 'staff',
            'employee_id' => 'HR2024001',
            'department' => 'Human Resources',
            'position' => 'HR Assistant',
            'hire_date' => '2020-02-20',
            'employment_status' => 'active',
            'phone' => '+220 234-5679',
            'is_active' => true,
        ]);

        // Computer Science Staff
        $csStaff1 = User::firstOrCreate([
            'email' => 'cs.staff1@ustms.edu.gm'
        ], [
            'name' => 'Mr. Bakary CS Assistant',
            'password' => bcrypt('password123'),
            'user_type' => 'staff',
            'employee_id' => 'CS2024001',
            'department' => 'Computer Science',
            'position' => 'CS Lab Assistant',
            'hire_date' => '2021-03-25',
            'employment_status' => 'active',
            'phone' => '+220 345-6790',
            'is_active' => true,
        ]);

        // Business Administration Staff
        $baStaff1 = User::firstOrCreate([
            'email' => 'ba.staff1@ustms.edu.gm'
        ], [
            'name' => 'Ms. Aminata BA Assistant',
            'password' => bcrypt('password123'),
            'user_type' => 'staff',
            'employee_id' => 'BA2024001',
            'department' => 'Business Administration',
            'position' => 'BA Administrative Assistant',
            'hire_date' => '2019-11-10',
            'employment_status' => 'active',
            'phone' => '+220 456-7891',
            'is_active' => true,
        ]);

        // Administration Staff
        $adminStaff1 = User::firstOrCreate([
            'email' => 'admin.staff1@ustms.edu.gm'
        ], [
            'name' => 'Mr. Ebrima Admin Assistant',
            'password' => bcrypt('password123'),
            'user_type' => 'staff',
            'employee_id' => 'ADM2024001',
            'department' => 'Administration',
            'position' => 'Administrative Assistant',
            'hire_date' => '2020-07-15',
            'employment_status' => 'active',
            'phone' => '+220 567-8902',
            'is_active' => true,
        ]);

        // Registry Director
        $registryDirector = User::firstOrCreate([
            'email' => 'registry.director@ustms.edu.gm'
        ], [
            'name' => 'Mrs. Isatou Registry Director',
            'password' => bcrypt('password123'),
            'user_type' => 'director',
            'employee_id' => 'DIR2024006',
            'department' => 'Registry',
            'position' => 'Director of Registry Services',
            'hire_date' => '2016-08-15',
            'employment_status' => 'active',
            'phone' => '+220 678-9012',
            'is_active' => true,
        ]);

        // Registry Staff
        $registryStaff1 = User::firstOrCreate([
            'email' => 'registry.staff1@ustms.edu.gm'
        ], [
            'name' => 'Ms. Fatou Registry Clerk',
            'password' => bcrypt('password123'),
            'user_type' => 'staff',
            'employee_id' => 'REG2024001',
            'department' => 'Registry',
            'position' => 'Registry Clerk',
            'hire_date' => '2019-09-20',
            'employment_status' => 'active',
            'phone' => '+220 789-0123',
            'is_active' => true,
        ]);

        // Student Affairs Director
        $studentAffairsDirector = User::firstOrCreate([
            'email' => 'student.affairs.director@ustms.edu.gm'
        ], [
            'name' => 'Dr. Mariam Student Affairs Director',
            'password' => bcrypt('password123'),
            'user_type' => 'director',
            'employee_id' => 'DIR2024007',
            'department' => 'Student Affairs',
            'position' => 'Director of Student Affairs',
            'hire_date' => '2017-05-10',
            'employment_status' => 'active',
            'phone' => '+220 890-1234',
            'is_active' => true,
        ]);

        // Student Affairs Staff
        $studentAffairsStaff1 = User::firstOrCreate([
            'email' => 'student.affairs.staff1@ustms.edu.gm'
        ], [
            'name' => 'Mr. Lamin Student Advisor',
            'password' => bcrypt('password123'),
            'user_type' => 'staff',
            'employee_id' => 'SA2024001',
            'department' => 'Student Affairs',
            'position' => 'Student Advisor',
            'hire_date' => '2020-08-15',
            'employment_status' => 'active',
            'phone' => '+220 901-2345',
            'is_active' => true,
        ]);

        // Procurement Director
        $procurementDirector = User::firstOrCreate([
            'email' => 'procurement.director@ustms.edu.gm'
        ], [
            'name' => 'Mr. Ebrima Procurement Director',
            'password' => bcrypt('password123'),
            'user_type' => 'director',
            'employee_id' => 'DIR2024008',
            'department' => 'Procurement',
            'position' => 'Director of Procurement Services',
            'hire_date' => '2018-06-12',
            'employment_status' => 'active',
            'phone' => '+220 012-3456',
            'is_active' => true,
        ]);

        // Procurement Staff
        $procurementStaff1 = User::firstOrCreate([
            'email' => 'procurement.staff1@ustms.edu.gm'
        ], [
            'name' => 'Ms. Awa Procurement Officer',
            'password' => bcrypt('password123'),
            'user_type' => 'staff',
            'employee_id' => 'PUR2024001',
            'department' => 'Procurement',
            'position' => 'Procurement Officer',
            'hire_date' => '2019-11-20',
            'employment_status' => 'active',
            'phone' => '+220 123-4567',
            'is_active' => true,
        ]);

        // Assign roles to users
        $userRole = Role::where('name', 'user')->first();
        $agentRole = Role::where('name', 'agent')->first();
        $managerRole = Role::where('name', 'manager')->first();
        $adminRole = Role::where('name', 'admin')->first();

        // Students get user role
        $student1->roles()->sync([$userRole->id]);
        $student2->roles()->sync([$userRole->id]);

        // Staff get agent role
        $staff1->roles()->sync([$agentRole->id]);
        $staff2->roles()->sync([$agentRole->id]);
        
        // IT Staff get agent role
        $itStaff1->roles()->sync([$agentRole->id]);
        $hrStaff1->roles()->sync([$agentRole->id]);
        $csStaff1->roles()->sync([$agentRole->id]);
        $baStaff1->roles()->sync([$agentRole->id]);
        $adminStaff1->roles()->sync([$agentRole->id]);
        $registryStaff1->roles()->sync([$agentRole->id]);
        $studentAffairsStaff1->roles()->sync([$agentRole->id]);
        $procurementStaff1->roles()->sync([$agentRole->id]);

        // Faculty get manager role (can manage department-related tickets)
        $faculty1->roles()->sync([$managerRole->id]);
        $faculty2->roles()->sync([$managerRole->id]);

        // Directors get admin role
        $director->roles()->sync([$adminRole->id]);
        $adminDirector->roles()->sync([$adminRole->id]);
        $hrDirector->roles()->sync([$adminRole->id]);
        $csDirector->roles()->sync([$adminRole->id]);
        $baDirector->roles()->sync([$adminRole->id]);
        $registryDirector->roles()->sync([$adminRole->id]);
        $studentAffairsDirector->roles()->sync([$adminRole->id]);
        $procurementDirector->roles()->sync([$adminRole->id]);

        // Staff members get agent role
        $itStaff1->roles()->sync([$agentRole->id]);
        $hrStaff1->roles()->sync([$agentRole->id]);
        $csStaff1->roles()->sync([$agentRole->id]);
        $baStaff1->roles()->sync([$agentRole->id]);
        $adminStaff1->roles()->sync([$agentRole->id]);
        $registryStaff1->roles()->sync([$agentRole->id]);
        $studentAffairsStaff1->roles()->sync([$agentRole->id]);
        $procurementStaff1->roles()->sync([$agentRole->id]);
    }
}
