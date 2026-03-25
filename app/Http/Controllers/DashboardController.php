<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Department;
use App\Models\PayrollRecord;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEmployees = Employee::count();
        $activeEmployees = Employee::active()->count();
        $totalDepartments = Department::count();
        $totalPayrollRecords = PayrollRecord::count();
        $pendingPayroll = PayrollRecord::where('status', 'pending')->count();
        $processedPayroll = PayrollRecord::where('status', 'processed')->count();
        
        $monthlyPayrollTotal = PayrollRecord::whereMonth('payroll_date', now()->month)
            ->whereYear('payroll_date', now()->year)
            ->sum('net_pay');

        $recentPayrollRecords = PayrollRecord::with('employee')
            ->latest()
            ->take(5)
            ->get();

        $departmentStats = Department::withCount('activeEmployees')
            ->get()
            ->map(function ($department) {
                return [
                    'name' => $department->name,
                    'active_employees' => $department->active_employees_count
                ];
            });

        return view('dashboard', compact(
            'totalEmployees',
            'activeEmployees', 
            'totalDepartments',
            'totalPayrollRecords',
            'pendingPayroll',
            'processedPayroll',
            'monthlyPayrollTotal',
            'recentPayrollRecords',
            'departmentStats'
        ));
    }
}
