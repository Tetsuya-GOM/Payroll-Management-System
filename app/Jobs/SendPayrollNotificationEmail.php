<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use App\Models\PayrollRecord;
use App\Mail\PayrollNotification;

class SendPayrollNotificationEmail implements ShouldQueue
{
    use Queueable;

    /**
     * The number of times the job may be attempted.
     *
     * @var int
     */
    public $tries = 3;

    /**
     * The number of seconds to wait before retrying the job.
     *
     * @var int
     */
    public $backoff = [10, 30, 60];

    /**
     * Create a new job instance.
     */
    public function __construct(
        public PayrollRecord $payrollRecord,
        public string $notificationType
    ) {
        $this->onQueue('emails');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $employee = $this->payrollRecord->employee;
            
            Mail::to($employee->email)->send(
                new PayrollNotification($this->payrollRecord, $this->notificationType)
            );

            \Log::info('Payroll notification email sent successfully', [
                'payroll_id' => $this->payrollRecord->payroll_id,
                'employee_email' => $employee->email,
                'notification_type' => $this->notificationType
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to send payroll notification email', [
                'payroll_id' => $this->payrollRecord->payroll_id,
                'error' => $e->getMessage(),
                'notification_type' => $this->notificationType
            ]);

            throw $e;
        }
    }

    /**
     * Get the tags that should be assigned to the job.
     *
     * @return array<int, string>
     */
    public function tags(): array
    {
        return ['payroll-notification', 'payroll:' . $this->payrollRecord->id];
    }
}
