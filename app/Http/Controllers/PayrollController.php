<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PayrollRecord;
use App\Models\Employee;
use App\Models\Deduction;

class PayrollController extends Controller
{
    public function index()
    {
        $payrolls = PayrollRecord::with('employee', 'deductions')->latest()->paginate(10);
        return view('payroll.index', compact('payrolls'));
    }

    public function create()
    {
        $employees = Employee::active()->with('department')->get();
        return view('payroll.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'payroll_date' => 'required|date',
            'period_start' => 'required|string',
            'period_end' => 'required|string',
            'overtime_hours' => 'nullable|numeric|min:0',
            'overtime_rate' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string'
        ]);

        $employee = Employee::findOrFail($request->employee_id);
        
        $overtimeHours = $request->overtime_hours ?? 0;
        $overtimeRate = $request->overtime_rate ?? 0;
        $overtimePay = $overtimeHours * $overtimeRate;

        $payroll = PayrollRecord::create([
            'employee_id' => $request->employee_id,
            'payroll_date' => $request->payroll_date,
            'period_start' => $request->period_start,
            'period_end' => $request->period_end,
            'basic_salary' => $employee->basic_salary,
            'overtime_hours' => $overtimeHours,
            'overtime_rate' => $overtimeRate,
            'overtime_pay' => $overtimePay,
            'gross_pay' => $employee->basic_salary + $overtimePay,
            'total_deductions' => 0,
            'net_pay' => $employee->basic_salary + $overtimePay,
            'status' => 'pending',
            'notes' => $request->notes
        ]);

        return redirect()->route('payroll.show', $payroll)
            ->with('success', 'Payroll record created successfully. You can now add deductions.');
    }

    public function show(PayrollRecord $payroll)
    {
        $payroll->load(['employee.department', 'deductions']);
        return view('payroll.show', compact('payroll'));
    }

    public function edit(PayrollRecord $payroll)
    {
        if ($payroll->status === 'paid') {
            return redirect()->route('payroll.show', $payroll)
                ->with('error', 'Cannot edit paid payroll records.');
        }

        $payroll->load(['employee', 'deductions']);
        return view('payroll.edit', compact('payroll'));
    }

    public function update(Request $request, PayrollRecord $payroll)
    {
        if ($payroll->status === 'paid') {
            return redirect()->route('payroll.show', $payroll)
                ->with('error', 'Cannot edit paid payroll records.');
        }

        $request->validate([
            'overtime_hours' => 'nullable|numeric|min:0',
            'overtime_rate' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string'
        ]);

        $overtimeHours = $request->overtime_hours ?? $payroll->overtime_hours;
        $overtimeRate = $request->overtime_rate ?? $payroll->overtime_rate;
        $overtimePay = $overtimeHours * $overtimeRate;

        $payroll->update([
            'overtime_hours' => $overtimeHours,
            'overtime_rate' => $overtimeRate,
            'overtime_pay' => $overtimePay,
            'gross_pay' => $payroll->basic_salary + $overtimePay,
            'notes' => $request->notes
        ]);

        $payroll->calculateNetPay();

        return redirect()->route('payroll.show', $payroll)
            ->with('success', 'Payroll record updated successfully.');
    }

    public function destroy(PayrollRecord $payroll)
    {
        if ($payroll->status === 'paid') {
            return redirect()->route('payroll.index')
                ->with('error', 'Cannot delete paid payroll records.');
        }

        $payroll->deductions()->delete();
        $payroll->delete();

        return redirect()->route('payroll.index')
            ->with('success', 'Payroll record deleted successfully.');
    }

    public function process(PayrollRecord $payroll)
    {
        if ($payroll->status === 'paid') {
            return redirect()->route('payroll.show', $payroll)
                ->with('error', 'Payroll is already marked as paid.');
        }

        $payroll->update(['status' => 'processed']);

        return redirect()->route('payroll.show', $payroll)
            ->with('success', 'Payroll processed successfully.');
    }

    public function addDeduction(Request $request, PayrollRecord $payroll)
    {
        if ($payroll->status === 'paid') {
            return redirect()->route('payroll.show', $payroll)
                ->with('error', 'Cannot add deductions to paid payroll records.');
        }

        $request->validate([
            'deduction_type' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'is_percentage' => 'boolean',
            'percentage_rate' => 'nullable|numeric|min:0|max:100'
        ]);

        $amount = $request->amount;
        
        if ($request->is_percentage && $request->percentage_rate) {
            $amount = ($payroll->gross_pay * $request->percentage_rate) / 100;
        }

        Deduction::create([
            'payroll_record_id' => $payroll->id,
            'deduction_type' => $request->deduction_type,
            'amount' => $amount,
            'description' => $request->description,
            'is_percentage' => $request->is_percentage,
            'percentage_rate' => $request->percentage_rate
        ]);

        $payroll->calculateNetPay();

        return redirect()->route('payroll.show', $payroll)
            ->with('success', 'Deduction added successfully.');
    }

    public function removeDeduction(Deduction $deduction)
    {
        $payroll = $deduction->payrollRecord;
        
        if ($payroll->status === 'paid') {
            return redirect()->route('payroll.show', $payroll)
                ->with('error', 'Cannot remove deductions from paid payroll records.');
        }

        $deduction->delete();
        $payroll->calculateNetPay();

        return redirect()->route('payroll.show', $payroll)
            ->with('success', 'Deduction removed successfully.');
    }
}
