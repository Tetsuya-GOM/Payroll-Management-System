<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Employee Management
    Route::resource('employees', EmployeeController::class);
    
    // Department Management
    Route::resource('departments', DepartmentController::class);
    
    // Payroll Management
    Route::resource('payroll', PayrollController::class);
    Route::post('/payroll/{payroll}/process', [PayrollController::class, 'process'])->name('payroll.process');
    Route::post('/payroll/{payroll}/deduction', [PayrollController::class, 'addDeduction'])->name('payroll.deduction.add');
    Route::delete('/deduction/{deduction}', [PayrollController::class, 'removeDeduction'])->name('deduction.remove');
    
    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/payroll', [ReportController::class, 'payrollReport'])->name('reports.payroll');
    Route::get('/reports/payroll/pdf', [ReportController::class, 'payrollPdf'])->name('reports.payroll.pdf');
    Route::get('/reports/payslip/{payroll}', [ReportController::class, 'employeePayslip'])->name('reports.payslip');
});

require __DIR__.'/auth.php';
