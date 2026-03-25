<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Employee;

class PayrollRecord extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'payroll_id',
        'employee_id',
        'payroll_date',
        'period_start',
        'period_end',
        'basic_salary',
        'overtime_hours',
        'overtime_rate',
        'overtime_pay',
        'gross_pay',
        'total_deductions',
        'net_pay',
        'status',
        'notes'
    ];

    protected $casts = [
        'payroll_date' => 'date',
        'basic_salary' => 'decimal:2',
        'overtime_hours' => 'decimal:2',
        'overtime_rate' => 'decimal:2',
        'overtime_pay' => 'decimal:2',
        'gross_pay' => 'decimal:2',
        'total_deductions' => 'decimal:2',
        'net_pay' => 'decimal:2'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function deductions()
    {
        return $this->hasMany(Deduction::class);
    }

    public function calculateNetPay()
    {
        $this->gross_pay = $this->basic_salary + $this->overtime_pay;
        $this->total_deductions = $this->deductions()->sum('amount');
        $this->net_pay = $this->gross_pay - $this->total_deductions;
        $this->save();
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($payroll) {
            $payroll->payroll_id = 'PR-' . date('Y') . '-' . str_pad(PayrollRecord::count() + 1, 5, '0', STR_PAD_LEFT);
        });
    }
}
