<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Employee Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Employee Header -->
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900">{{ $employee->full_name }}</h3>
                            <p class="text-sm text-gray-500">{{ $employee->employee_id }}</p>
                        </div>
                        <div class="flex space-x-2">
                            <a href="{{ route('employees.edit', $employee) }}" class="inline-flex items-center px-3 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                                Edit
                            </a>
                            <a href="{{ route('employees.index') }}" class="inline-flex items-center px-3 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400">
                                Back to List
                            </a>
                        </div>
                    </div>

                    <!-- Employee Information -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-sm font-medium text-gray-500 mb-2">Personal Information</h4>
                            <div class="space-y-2">
                                <p class="text-sm"><span class="font-medium">Email:</span> {{ $employee->email }}</p>
                                <p class="text-sm"><span class="font-medium">Phone:</span> {{ $employee->phone ?? 'N/A' }}</p>
                                <p class="text-sm"><span class="font-medium">Status:</span> 
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                        {{ $employee->status == 'active' ? 'bg-green-100 text-green-800' : 
                                           ($employee->status == 'inactive' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                        {{ ucfirst($employee->status) }}
                                    </span>
                                </p>
                            </div>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-sm font-medium text-gray-500 mb-2">Job Information</h4>
                            <div class="space-y-2">
                                <p class="text-sm"><span class="font-medium">Position:</span> {{ $employee->position }}</p>
                                <p class="text-sm"><span class="font-medium">Department:</span> {{ $employee->department->name ?? 'N/A' }}</p>
                                <p class="text-sm"><span class="font-medium">Hire Date:</span> {{ $employee->hire_date->format('M d, Y') }}</p>
                            </div>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-sm font-medium text-gray-500 mb-2">Financial Information</h4>
                            <div class="space-y-2">
                                <p class="text-sm"><span class="font-medium">Basic Salary:</span> ₱{{ number_format($employee->basic_salary, 2) }}</p>
                                <p class="text-sm"><span class="font-medium">Bank:</span> {{ $employee->bank_name ?? 'N/A' }}</p>
                                <p class="text-sm"><span class="font-medium">Account:</span> {{ $employee->bank_account ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Payroll Records -->
                    <div class="border-t pt-6">
                        <h4 class="text-lg font-medium text-gray-900 mb-4">Recent Payroll Records</h4>
                        
                        @if($employee->payrollRecords->count() > 0)
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payroll ID</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Period</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gross Pay</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deductions</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Net Pay</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($employee->payrollRecords as $record)
                                            <tr>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $record->payroll_id }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $record->period_start }} - {{ $record->period_end }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">₱{{ number_format($record->gross_pay, 2) }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">₱{{ number_format($record->total_deductions, 2) }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">₱{{ number_format($record->net_pay, 2) }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                                        {{ $record->status == 'paid' ? 'bg-green-100 text-green-800' : 
                                                           ($record->status == 'processed' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800') }}">
                                                        {{ ucfirst($record->status) }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-8 bg-gray-50 rounded-lg">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">No payroll records</h3>
                                <p class="mt-1 text-sm text-gray-500">This employee doesn't have any payroll records yet.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
