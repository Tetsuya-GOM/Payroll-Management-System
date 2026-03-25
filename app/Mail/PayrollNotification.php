<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\PayrollRecord;

class PayrollNotification extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public PayrollRecord $payrollRecord,
        public string $notificationType
    ) {
        //
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = match($this->notificationType) {
            'processed' => 'Payroll Processed - ' . $this->payrollRecord->payroll_id,
            'paid' => 'Payroll Paid - ' . $this->payrollRecord->payroll_id,
            default => 'Payroll Notification - ' . $this->payrollRecord->payroll_id
        };

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.payroll-notification',
            with: [
                'payrollRecord' => $this->payrollRecord,
                'notificationType' => $this->notificationType,
                'employee' => $this->payrollRecord->employee,
                'deductions' => $this->payrollRecord->deductions,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        // You could attach PDF payslip here if needed
        return [];
    }
}
