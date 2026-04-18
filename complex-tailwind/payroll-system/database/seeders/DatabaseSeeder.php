<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Permissions
        $permissions = [
            'create-payroll',
            'approve-payroll',
            'process-payroll',
            'export-payroll',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Roles
        $roles = [
            'Director' => ['export-payroll'],
            'Manager' => ['approve-payroll'],
            'Finance' => ['create-payroll', 'process-payroll'],
        ];

        foreach ($roles as $name => $perms) {
            $role = Role::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
            $role->syncPermissions($perms);
        }

        // Users
        $users = [
            ['name' => 'John Director', 'email' => 'director@example.com', 'password' => Hash::make('password'), 'role' => 'Director'],
            ['name' => 'Jane Manager', 'email' => 'manager@example.com', 'password' => Hash::make('password'), 'role' => 'Manager'],
            ['name' => 'Alice Finance', 'email' => 'finance@example.com', 'password' => Hash::make('password'), 'role' => 'Finance'],
        ];

        foreach ($users as $userData) {
            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => $userData['password'],
                ]
            );
            $user->assignRole($userData['role']);
        }

        // Employees - Fixed the data types and added more sample data
        $employees = [
            [
                'email' => 'employee1@example.com',
                'name' => 'Employee One',
                'nik' => '1234567890123456',
                'base_salary' => 5000000.00, // Ensure decimal format
            ],
            [
                'email' => 'employee2@example.com',
                'name' => 'Employee Two',
                'nik' => '1234567890123457',
                'base_salary' => 6000000.00,
            ],
            [
                'email' => 'employee3@example.com',
                'name' => 'Employee Three',
                'nik' => '1234567890123458',
                'base_salary' => 4500000.00,
            ],
        ];

        foreach ($employees as $employeeData) {
            Employee::firstOrCreate(
                ['email' => $employeeData['email']],
                [
                    'name' => $employeeData['name'],
                    'nik' => $employeeData['nik'],
                    'base_salary' => $employeeData['base_salary'],
                ]
            );
        }
    }
}
