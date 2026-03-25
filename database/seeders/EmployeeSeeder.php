<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Employee;
use App\Models\Department;
use Illuminate\Support\Str;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = Department::pluck('id', 'name')->toArray();
        
        $employees = [
            [
                'employee_id' => 'EMP001',
                'first_name' => 'John',
                'last_name' => 'Smith',
                'email' => 'john.smith@company.com',
                'phone' => '09123456789',
                'hire_date' => '2022-01-15',
                'position' => 'Senior Developer',
                'basic_salary' => 45000.00,
                'department_id' => $departments['Information Technology'],
                'bank_account' => '1234567890',
                'bank_name' => 'BDO',
                'status' => 'active',
            ],
            [
                'employee_id' => 'EMP002',
                'first_name' => 'Maria',
                'last_name' => 'Santos',
                'email' => 'maria.santos@company.com',
                'phone' => '09234567890',
                'hire_date' => '2021-06-20',
                'position' => 'HR Manager',
                'basic_salary' => 38000.00,
                'department_id' => $departments['Human Resources'],
                'bank_account' => '0987654321',
                'bank_name' => 'BPI',
                'status' => 'active',
            ],
            [
                'employee_id' => 'EMP003',
                'first_name' => 'Carlos',
                'last_name' => 'Reyes',
                'email' => 'carlos.reyes@company.com',
                'phone' => '09345678901',
                'hire_date' => '2020-03-10',
                'position' => 'Finance Officer',
                'basic_salary' => 42000.00,
                'department_id' => $departments['Finance'],
                'bank_account' => '1122334455',
                'bank_name' => 'Metrobank',
                'status' => 'active',
            ],
            [
                'employee_id' => 'EMP004',
                'first_name' => 'Ana',
                'last_name' => 'Lopez',
                'email' => 'ana.lopez@company.com',
                'phone' => '09456789012',
                'hire_date' => '2022-09-05',
                'position' => 'Marketing Specialist',
                'basic_salary' => 35000.00,
                'department_id' => $departments['Marketing'],
                'bank_account' => '5566778899',
                'bank_name' => 'UnionBank',
                'status' => 'active',
            ],
            [
                'employee_id' => 'EMP005',
                'first_name' => 'Roberto',
                'last_name' => 'Garcia',
                'email' => 'roberto.garcia@company.com',
                'phone' => '09567890123',
                'hire_date' => '2019-12-01',
                'position' => 'Operations Manager',
                'basic_salary' => 48000.00,
                'department_id' => $departments['Operations'],
                'bank_account' => '9988776655',
                'bank_name' => 'PNB',
                'status' => 'active',
            ],
            [
                'employee_id' => 'EMP006',
                'first_name' => 'Jennifer',
                'last_name' => 'Lee',
                'email' => 'jennifer.lee@company.com',
                'phone' => '09678901234',
                'hire_date' => '2023-02-14',
                'position' => 'Junior Developer',
                'basic_salary' => 32000.00,
                'department_id' => $departments['Information Technology'],
                'bank_account' => '2233445566',
                'bank_name' => 'BDO',
                'status' => 'active',
            ],
            [
                'employee_id' => 'EMP007',
                'first_name' => 'Michael',
                'last_name' => 'Brown',
                'email' => 'michael.brown@company.com',
                'phone' => '09789012345',
                'hire_date' => '2021-11-30',
                'position' => 'Accountant',
                'basic_salary' => 36000.00,
                'department_id' => $departments['Finance'],
                'bank_account' => '3344556677',
                'bank_name' => 'BPI',
                'status' => 'active',
            ],
        ];

        foreach ($employees as $employee) {
            Employee::create($employee);
        }
    }
}
