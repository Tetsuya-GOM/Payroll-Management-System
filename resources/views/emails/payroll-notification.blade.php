<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payroll Notification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: #2563eb;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .content {
            background: #f9fafb;
            padding: 30px;
            border: 1px solid #e5e7eb;
            border-top: none;
        }
        .payroll-details {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border: 1px solid #e5e7eb;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #f3f4f6;
        }
        .detail-row:last-child {
            border-bottom: none;
            font-weight: bold;
            font-size: 1.1em;
            color: #059669;
        }
        .deductions {
            background: #fef2f2;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.875em;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-processed {
            background: #dbeafe;
            color: #1e40af;
        }
        .status-paid {
            background: #d1fae5;
            color: #065f46;
        }
        .footer {
            text-align: center;
            padding: 20px;
            color: #6b7280;
            font-size: 0.875em;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Payroll Management System</h1>
        <p>Official Payroll Notification</p>
    </div>

    <div class="content">
        <p>Dear {{ $employee->full_name }},</p>

        @if($notificationType === 'processed')
            <p>Your payroll for the period <strong>{{ $payrollRecord->period_start }} to {{ $payrollRecord->period_end }}</strong> has been processed and is ready for payment.</p>
        @elseif($notificationType === 'paid')
            <p>Your payroll for the period <strong>{{ $payrollRecord->period_start }} to {{ $payrollRecord->period_end }}</strong> has been paid and deposited to your bank account.</p>
        @endif

        <div class="payroll-details">
            <h3>Payroll Details</h3>
            <div class="detail-row">
                <span>Payroll ID:</span>
                <span>{{ $payrollRecord->payroll_id }}</span>
            </div>
            <div class="detail-row">
                <span>Payroll Date:</span>
                <span>{{ $payrollRecord->payroll_date->format('F d, Y') }}</span>
            </div>
            <div class="detail-row">
                <span>Period:</span>
                <span>{{ $payrollRecord->period_start }} - {{ $payrollRecord->period_end }}</span>
            </div>
            <div class="detail-row">
                <span>Basic Salary:</span>
                <span>₱{{ number_format($payrollRecord->basic_salary, 2) }}</span>
            </div>
            @if($payrollRecord->overtime_pay > 0)
            <div class="detail-row">
                <span>Overtime Pay:</span>
                <span>₱{{ number_format($payrollRecord->overtime_pay, 2) }}</span>
            </div>
            @endif
            <div class="detail-row">
                <span>Gross Pay:</span>
                <span>₱{{ number_format($payrollRecord->gross_pay, 2) }}</span>
            </div>

            @if($deductions->count() > 0)
            <div class="deductions">
                <h4>Deductions</h4>
                @foreach($deductions as $deduction)
                <div class="detail-row">
                    <span>{{ $deduction->deduction_type }}:</span>
                    <span>₱{{ number_format($deduction->amount, 2) }}</span>
                </div>
                @endforeach
            </div>
            @endif

            <div class="detail-row">
                <span>Total Deductions:</span>
                <span>₱{{ number_format($payrollRecord->total_deductions, 2) }}</span>
            </div>
            <div class="detail-row">
                <span>Net Pay:</span>
                <span>₱{{ number_format($payrollRecord->net_pay, 2) }}</span>
            </div>
        </div>

        <div style="text-align: center; margin: 20px 0;">
            <span class="status-badge status-{{ $notificationType }}">
                {{ ucfirst($notificationType) }}
            </span>
        </div>

        @if($notificationType === 'processed')
            <p><strong>Note:</strong> Your payroll will be deposited to your bank account ({{ $employee->bank_name }} - {{ $employee->bank_account }}) within 2-3 business days.</p>
        @endif

        <p>If you have any questions about this payroll, please contact the HR department.</p>

        <p>Thank you for your service!</p>
    </div>

    <div class="footer">
        <p>This is an automated message from the Payroll Management System.</p>
        <p>&copy; {{ date('Y') }} Payroll Management System. All rights reserved.</p>
    </div>
</body>
</html>
