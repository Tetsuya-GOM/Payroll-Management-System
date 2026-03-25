<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payslip - {{ $payroll->payroll_id }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .payslip-container {
            max-width: 800px;
            margin: 0 auto;
            border: 2px solid #2563eb;
            border-radius: 10px;
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #2563eb, #1e40af);
            color: white;
            padding: 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
            opacity: 0.9;
        }
        .content {
            padding: 30px;
        }
        .employee-info {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #2563eb;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }
        .info-item {
            display: flex;
            justify-content: space-between;
        }
        .info-label {
            font-weight: bold;
            color: #475569;
        }
        .payroll-details {
            margin-bottom: 20px;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .details-table th,
        .details-table td {
            border: 1px solid #e2e8f0;
            padding: 10px;
            text-align: left;
        }
        .details-table th {
            background: #f1f5f9;
            font-weight: bold;
            color: #475569;
        }
        .details-table .text-right {
            text-align: right;
        }
        .deductions-section {
            background: #fef2f2;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .deductions-table {
            width: 100%;
            border-collapse: collapse;
        }
        .deductions-table th,
        .deductions-table td {
            border: 1px solid #fecaca;
            padding: 8px;
            text-align: left;
        }
        .deductions-table th {
            background: #fee2e2;
            font-weight: bold;
            color: #991b1b;
        }
        .summary-row {
            font-weight: bold;
            font-size: 14px;
            background: #f0f9ff !important;
        }
        .summary-row td {
            border-top: 2px solid #2563eb !important;
        }
        .status-section {
            text-align: center;
            margin: 20px 0;
        }
        .status-badge {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-processed { background: #dbeafe; color: #1e40af; }
        .status-paid { background: #d1fae5; color: #065f46; }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            color: #64748b;
            font-size: 11px;
        }
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 72px;
            color: #e2e8f0;
            opacity: 0.3;
            font-weight: bold;
            z-index: -1;
        }
    </style>
</head>
<body>
    <div class="watermark">{{ $payroll->status }}</div>
    
    <div class="payslip-container">
        <div class="header">
            <h1>PAYSLIP</h1>
            <p>{{ $payroll->payroll_id }}</p>
            <p>Pay Period: {{ $payroll->period_start }} to {{ $payroll->period_end }}</p>
        </div>

        <div class="content">
            <div class="employee-info">
                <h3>Employee Information</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">Name:</span>
                        <span>{{ $payroll->employee->full_name }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Employee ID:</span>
                        <span>{{ $payroll->employee->employee_id }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Department:</span>
                        <span>{{ $payroll->employee->department->name ?? 'N/A' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Position:</span>
                        <span>{{ $payroll->employee->position }}</span>
                    </div>
                </div>
            </div>

            <div class="payroll-details">
                <h3>Payroll Details</h3>
                <table class="details-table">
                    <tr>
                        <th>Description</th>
                        <th class="text-right">Amount</th>
                    </tr>
                    <tr>
                        <td>Basic Salary</td>
                        <td class="text-right">₱{{ number_format($payroll->basic_salary, 2) }}</td>
                    </tr>
                    @if($payroll->overtime_pay > 0)
                    <tr>
                        <td>Overtime Pay ({{ $payroll->overtime_hours }} hrs @ ₱{{ number_format($payroll->overtime_rate, 2) }}/hr)</td>
                        <td class="text-right">₱{{ number_format($payroll->overtime_pay, 2) }}</td>
                    </tr>
                    @endif
                    <tr class="summary-row">
                        <td>Gross Pay</td>
                        <td class="text-right">₱{{ number_format($payroll->gross_pay, 2) }}</td>
                    </tr>
                </table>
            </div>

            @if($payroll->deductions->count() > 0)
            <div class="deductions-section">
                <h3>Deductions</h3>
                <table class="deductions-table">
                    <tr>
                        <th>Deduction Type</th>
                        <th class="text-right">Amount</th>
                    </tr>
                    @foreach($payroll->deductions as $deduction)
                    <tr>
                        <td>{{ $deduction->deduction_type }} {{ $deduction->description ? '(' . $deduction->description . ')' : '' }}</td>
                        <td class="text-right">₱{{ number_format($deduction->amount, 2) }}</td>
                    </tr>
                    @endforeach
                    <tr class="summary-row">
                        <td>Total Deductions</td>
                        <td class="text-right">₱{{ number_format($payroll->total_deductions, 2) }}</td>
                    </tr>
                </table>
            </div>
            @endif

            <div class="payroll-details">
                <table class="details-table">
                    <tr class="summary-row">
                        <td>NET PAY</td>
                        <td class="text-right" style="font-size: 18px; color: #059669;">
                            ₱{{ number_format($payroll->net_pay, 2) }}
                        </td>
                    </tr>
                </table>
            </div>

            <div class="status-section">
                <span class="status-badge status-{{ $payroll->status }}">
                    {{ ucfirst($payroll->status) }}
                </span>
            </div>

            @if($payroll->employee->bank_name && $payroll->employee->bank_account)
            <div class="employee-info">
                <h3>Bank Information</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">Bank Name:</span>
                        <span>{{ $payroll->employee->bank_name }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Account Number:</span>
                        <span>{{ $payroll->employee->bank_account }}</span>
                    </div>
                </div>
            </div>
            @endif

            <div class="footer">
                <p>This is an official payslip from the Payroll Management System.</p>
                <p>Generated on: {{ now()->format('F d, Y H:i:s') }}</p>
                <p>&copy; {{ date('Y') }} Payroll Management System. All rights reserved.</p>
            </div>
        </div>
    </div>
</body>
</html>
