<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payroll Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #2563eb;
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .summary {
            background: #f8fafc;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #e2e8f0;
        }
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }
        .summary-item {
            text-align: center;
        }
        .summary-label {
            font-size: 11px;
            color: #64748b;
            margin-bottom: 5px;
        }
        .summary-value {
            font-size: 16px;
            font-weight: bold;
            color: #1e293b;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #e2e8f0;
            padding: 8px;
            text-align: left;
        }
        th {
            background: #f1f5f9;
            font-weight: bold;
            color: #475569;
        }
        .status-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-processed { background: #dbeafe; color: #1e40af; }
        .status-paid { background: #d1fae5; color: #065f46; }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            color: #64748b;
            font-size: 11px;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Payroll Management System</h1>
        <p>Payroll Report</p>
        <p>Generated on: {{ now()->format('F d, Y H:i:s') }}</p>
    </div>

    <div class="summary">
        <div class="summary-grid">
            <div class="summary-item">
                <div class="summary-label">Total Records</div>
                <div class="summary-value">{{ $totalRecords }}</div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Total Gross Pay</div>
                <div class="summary-value">₱{{ number_format($totalGross, 2) }}</div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Total Deductions</div>
                <div class="summary-value">₱{{ number_format($totalDeductions, 2) }}</div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Total Net Pay</div>
                <div class="summary-value">₱{{ number_format($totalNet, 2) }}</div>
            </div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Payroll ID</th>
                <th>Employee Name</th>
                <th>Department</th>
                <th>Period</th>
                <th>Basic Salary</th>
                <th>Overtime Pay</th>
                <th>Gross Pay</th>
                <th>Deductions</th>
                <th>Net Pay</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($payrolls as $payroll)
                <tr>
                    <td>{{ $payroll->payroll_id }}</td>
                    <td>{{ $payroll->employee->full_name }}</td>
                    <td>{{ $payroll->employee->department->name ?? 'N/A' }}</td>
                    <td>{{ $payroll->period_start }} - {{ $payroll->period_end }}</td>
                    <td class="text-right">₱{{ number_format($payroll->basic_salary, 2) }}</td>
                    <td class="text-right">₱{{ number_format($payroll->overtime_pay, 2) }}</td>
                    <td class="text-right">₱{{ number_format($payroll->gross_pay, 2) }}</td>
                    <td class="text-right">₱{{ number_format($payroll->total_deductions, 2) }}</td>
                    <td class="text-right">₱{{ number_format($payroll->net_pay, 2) }}</td>
                    <td class="text-center">
                        <span class="status-badge status-{{ $payroll->status }}">
                            {{ ucfirst($payroll->status) }}
                        </span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>This report was generated automatically by the Payroll Management System.</p>
        <p>&copy; {{ date('Y') }} Payroll Management System. All rights reserved.</p>
    </div>
</body>
</html>
