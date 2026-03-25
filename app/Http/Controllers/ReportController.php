<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PayrollRecord;
use App\Models\Employee;
use App\Models\Department;
use Spatie\LaravelPdf\Facades\Pdf;

class ReportController extends Controller
{
    public function index()
    {
        $departments = Department::where('is_active', true)->pluck('name', 'id');
        return view('reports.index', compact('departments'));
    }

    public function payrollReport(Request $request)
    {
        $query = PayrollRecord::with(['employee.department', 'deductions']);

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('payroll_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('payroll_date', '<=', $request->date_to);
        }

        // Filter by department
        if ($request->filled('department_id')) {
            $query->whereHas('employee', function($q) use ($request) {
                $q->where('department_id', $request->department_id);
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $payrolls = $query->latest()->get();

        // Calculate statistics
        $totalGross = $payrolls->sum('gross_pay');
        $totalDeductions = $payrolls->sum('total_deductions');
        $totalNet = $payrolls->sum('net_pay');
        $totalRecords = $payrolls->count();

        return view('reports.payroll', compact(
            'payrolls',
            'totalGross',
            'totalDeductions',
            'totalNet',
            'totalRecords'
        ));
    }

    public function payrollPdf(Request $request)
    {
        $query = PayrollRecord::with(['employee.department', 'deductions']);

        // Apply same filters as the report
        if ($request->filled('date_from')) {
            $query->whereDate('payroll_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('payroll_date', '<=', $request->date_to);
        }
        if ($request->filled('department_id')) {
            $query->whereHas('employee', function($q) use ($request) {
                $q->where('department_id', $request->department_id);
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $payrolls = $query->latest()->get();

        // Calculate statistics
        $totalGross = $payrolls->sum('gross_pay');
        $totalDeductions = $payrolls->sum('total_deductions');
        $totalNet = $payrolls->sum('net_pay');
        $totalRecords = $payrolls->count();

        // Generate filename
        $filename = 'payroll_report_' . date('Y-m-d_H-i-s') . '.pdf';

        // Generate PDF
        return Pdf::view('reports.payroll-pdf', compact(
            'payrolls',
            'totalGross',
            'totalDeductions',
            'totalNet',
            'totalRecords'
        ))->download($filename);
    }

    public function employeePayslip(PayrollRecord $payroll)
    {
        $payroll->load(['employee.department', 'deductions']);

        $filename = 'payslip_' . $payroll->payroll_id . '_' . $payroll->employee->employee_id . '.pdf';

        return Pdf::view('reports.payslip-pdf', compact('payroll'))->download($filename);
    }
}
