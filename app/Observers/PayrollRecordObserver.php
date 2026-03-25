<?php

namespace App\Observers;

use App\Models\PayrollRecord;
use App\Models\Employee;
use App\Jobs\SendPayrollNotificationEmail;

class PayrollRecordObserver
{
    /**
     * Handle PayrollRecord "created" event.
     */
    public function created(PayrollRecord $payrollRecord): void
    {
        // Log the payroll creation
        \Log::info('Payroll record created', [
            'payroll_id' => $payrollRecord->payroll_id,
            'employee_id' => $payrollRecord->employee_id,
            'net_pay' => $payrollRecord->net_pay
        ]);

        // Automatically add standard deductions if none exist
        $this->addStandardDeductions($payrollRecord);
    }

    /**
     * Handle PayrollRecord "updated" event.
     */
    public function updated(PayrollRecord $payrollRecord): void
    {
        // Send email notification when status changes to 'processed' or 'paid'
        if ($payrollRecord->wasChanged('status')) {
            $this->handleStatusChange($payrollRecord);
        }

        // Log the payroll update
        \Log::info('Payroll record updated', [
            'payroll_id' => $payrollRecord->payroll_id,
            'changes' => $payrollRecord->getChanges(),
            'new_status' => $payrollRecord->status
        ]);
    }

    /**
     * Handle PayrollRecord "deleted" event.
     */
    public function deleted(PayrollRecord $payrollRecord): void
    {
        // Log the payroll deletion
        \Log::info('Payroll record deleted', [
            'payroll_id' => $payrollRecord->payroll_id,
            'employee_id' => $payrollRecord->employee_id
        ]);
    }

    /**
     * Add standard deductions to a new payroll record
     */
    private function addStandardDeductions(PayrollRecord $payrollRecord): void
    {
        // Only add if no deductions exist and status is pending
        if ($payrollRecord->deductions()->count() === 0 && $payrollRecord->status === 'pending') {
            $standardDeductions = [
                [
                    'deduction_type' => 'SSS',
                    'amount' => $payrollRecord->gross_pay * 0.045, // 4.5%
                    'description' => 'SSS Contribution',
                    'is_percentage' => true,
                    'percentage_rate' => 4.50
                ],
                [
                    'deduction_type' => 'PhilHealth',
                    'amount' => $payrollRecord->gross_pay * 0.05, // 5%
                    'description' => 'PhilHealth Contribution',
                    'is_percentage' => true,
                    'percentage_rate' => 5.00
                ],
                [
                    'deduction_type' => 'Pag-IBIG',
                    'amount' => min(100, $payrollRecord->gross_pay * 0.02), // 2% or max 100
                    'description' => 'Pag-IBIG Contribution',
                    'is_percentage' => true,
                    'percentage_rate' => 2.00
                ]
            ];

            foreach ($standardDeductions as $deduction) {
                $payrollRecord->deductions()->create($deduction);
            }
        }
    }

    /**
     * Handle payroll status changes
     */
    private function handleStatusChange(PayrollRecord $payrollRecord): void
    {
        switch ($payrollRecord->status) {
            case 'processed':
                // Queue email notification for processed payroll
                SendPayrollNotificationEmail::dispatch($payrollRecord, 'processed');
                break;

            case 'paid':
                // Queue email notification for paid payroll
                SendPayrollNotificationEmail::dispatch($payrollRecord, 'paid');
                break;
        }
    }
}
