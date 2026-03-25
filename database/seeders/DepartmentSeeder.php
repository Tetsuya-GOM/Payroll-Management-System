<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            [
                'name' => 'Human Resources',
                'description' => 'Manages employee relations, recruitment, and company policies',
                'manager_name' => 'Juan Dela Cruz',
                'contact_email' => 'hr@company.com',
                'contact_phone' => '123-456-7890',
                'is_active' => true,
            ],
            [
                'name' => 'Information Technology',
                'description' => 'Handles all technology infrastructure and software development',
                'manager_name' => 'Maria Santos',
                'contact_email' => 'it@company.com',
                'contact_phone' => '123-456-7891',
                'is_active' => true,
            ],
            [
                'name' => 'Finance',
                'description' => 'Manages financial planning, accounting, and payroll',
                'manager_name' => 'Carlos Reyes',
                'contact_email' => 'finance@company.com',
                'contact_phone' => '123-456-7892',
                'is_active' => true,
            ],
            [
                'name' => 'Marketing',
                'description' => 'Handles marketing campaigns and brand management',
                'manager_name' => 'Ana Lopez',
                'contact_email' => 'marketing@company.com',
                'contact_phone' => '123-456-7893',
                'is_active' => true,
            ],
            [
                'name' => 'Operations',
                'description' => 'Manages day-to-day operations and logistics',
                'manager_name' => 'Roberto Garcia',
                'contact_email' => 'operations@company.com',
                'contact_phone' => '123-456-7894',
                'is_active' => true,
            ],
        ];

        foreach ($departments as $department) {
            Department::create($department);
        }
    }
}
