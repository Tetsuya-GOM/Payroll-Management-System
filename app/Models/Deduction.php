<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Deduction extends Model
{
    protected $fillable = [
        'payroll_record_id',
        'deduction_type',
        'amount',
        'description',
        'is_percentage',
        'percentage_rate'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'is_percentage' => 'boolean',
        'percentage_rate' => 'decimal:2'
    ];

    public function payrollRecord()
    {
        return $this->belongsTo(PayrollRecord::class);
    }

    public static function getCommonDeductionTypes()
    {
        return [
            'Tax' => 'Tax',
            'SSS' => 'SSS',
            'PhilHealth' => 'PhilHealth',
            'Pag-IBIG' => 'Pag-IBIG',
            'Loan' => 'Loan',
            'Others' => 'Others'
        ];
    }
}
