<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Payroll Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Payroll Header -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900">{{ $payroll->payroll_id }}</h3>
                            <p class="text-sm text-gray-500 mt-1">{{ $payroll->period_start }} - {{ $payroll->period_end }}</p>
                        </div>
                        <div class="flex space-x-2">
                            <a href="{{ route('reports.payslip', $payroll) }}" class="inline-flex items-center px-3 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700">
                                Download Payslip
                            </a>
                            @if($payroll->status !== 'paid')
                                <a href="{{ route('payroll.edit', $payroll) }}" class="inline-flex items-center px-3 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                                    Edit
                                </a>
                                <form action="{{ route('payroll.process', $payroll) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to process this payroll?')">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center px-3 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700">
                                        Process
                                    </button>
                                </form>
                            @endif
                            <a href="{{ route('payroll.index') }}" class="inline-flex items-center px-3 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400">
                                Back
                            </a>
                        </div>
                    </div>

                    <!-- Employee Information -->
                    <div class="bg-gray-50 p-4 rounded-lg mb-6">
                        <h4 class="text-sm font-medium text-gray-500 mb-3">Employee Information</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <p class="text-sm"><span class="font-medium">Name:</span> {{ $payroll->employee->full_name }}</p>
                                <p class="text-sm"><span class="font-medium">ID:</span> {{ $payroll->employee->employee_id }}</p>
                            </div>
                            <div>
                                <p class="text-sm"><span class="font-medium">Position:</span> {{ $payroll->employee->position }}</p>
                                <p class="text-sm"><span class="font-medium">Department:</span> {{ $payroll->employee->department->name ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <p class="text-sm"><span class="font-medium">Email:</span> {{ $payroll->employee->email }}</p>
                                <p class="text-sm"><span class="font-medium">Status:</span> 
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                        {{ $payroll->employee->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ ucfirst($payroll->employee->status) }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Payroll Calculation -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Earnings -->
                        <div class="bg-white border border-gray-200 rounded-lg p-4">
                            <h4 class="text-sm font-medium text-gray-900 mb-3">Earnings</h4>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Basic Salary:</span>
                                    <span class="text-sm font-medium">₱{{ number_format($payroll->basic_salary, 2) }}</span>
                                </div>
                                @if($payroll->overtime_pay > 0)
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Overtime Pay ({{ $payroll->overtime_hours }} hrs):</span>
                                    <span class="text-sm font-medium">₱{{ number_format($payroll->overtime_pay, 2) }}</span>
                                </div>
                                @endif
                                <div class="flex justify-between pt-2 border-t border-gray-200">
                                    <span class="text-sm font-medium text-gray-900">Gross Pay:</span>
                                    <span class="text-sm font-bold text-gray-900">₱{{ number_format($payroll->gross_pay, 2) }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Deductions -->
                        <div class="bg-white border border-gray-200 rounded-lg p-4">
                            <h4 class="text-sm font-medium text-gray-900 mb-3">Deductions</h4>
                            @if($payroll->deductions->count() > 0)
                                <div class="space-y-2">
                                    @foreach($payroll->deductions as $deduction)
                                        <div class="flex justify-between">
                                            <span class="text-sm text-gray-600">{{ $deduction->deduction_type }}:</span>
                                            <span class="text-sm font-medium">₱{{ number_format($deduction->amount, 2) }}</span>
                                        </div>
                                    @endforeach
                                    <div class="flex justify-between pt-2 border-t border-gray-200">
                                        <span class="text-sm font-medium text-gray-900">Total Deductions:</span>
                                        <span class="text-sm font-bold text-red-600">-₱{{ number_format($payroll->total_deductions, 2) }}</span>
                                    </div>
                                </div>
                            @else
                                <p class="text-sm text-gray-500">No deductions applied.</p>
                            @endif
                        </div>
                    </div>

                    <!-- Net Pay -->
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4 mt-6">
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-medium text-green-800">NET PAY:</span>
                            <span class="text-2xl font-bold text-green-800">₱{{ number_format($payroll->net_pay, 2) }}</span>
                        </div>
                    </div>

                    <!-- Additional Information -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-sm font-medium text-gray-900 mb-3">Payroll Information</h4>
                            <div class="space-y-2">
                                <p class="text-sm"><span class="font-medium">Payroll Date:</span> {{ $payroll->payroll_date->format('F d, Y') }}</p>
                                <p class="text-sm"><span class="font-medium">Status:</span> 
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                        {{ $payroll->status == 'paid' ? 'bg-green-100 text-green-800' : 
                                           ($payroll->status == 'processed' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800') }}">
                                        {{ ucfirst($payroll->status) }}
                                    </span>
                                </p>
                                <p class="text-sm"><span class="font-medium">Created:</span> {{ $payroll->created_at->format('M d, Y H:i') }}</p>
                            </div>
                        </div>

                        @if($payroll->notes)
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-sm font-medium text-gray-900 mb-3">Notes</h4>
                            <p class="text-sm text-gray-600">{{ $payroll->notes }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Add Deduction Form -->
            @if($payroll->status !== 'paid')
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-6">
                <div class="p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Add Deduction</h4>
                    <form action="{{ route('payroll.deduction.add', $payroll) }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @csrf
                        <div>
                            <label for="deduction_type" class="block text-sm font-medium text-gray-700">Deduction Type</label>
                            <select id="deduction_type" name="deduction_type" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                @foreach(App\Models\Deduction::getCommonDeductionTypes() as $key => $value)
                                    <option value="{{ $value }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="amount" class="block text-sm font-medium text-gray-700">Amount</label>
                            <input type="number" id="amount" name="amount" step="0.01" min="0" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        </div>
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                            <input type="text" id="description" name="description"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700">
                                Add Deduction
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            @endif

            <!-- Existing Deductions -->
            @if($payroll->deductions->count() > 0)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-6">
                <div class="p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Current Deductions</h4>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($payroll->deductions as $deduction)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $deduction->deduction_type }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $deduction->description ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">₱{{ number_format($deduction->amount, 2) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            @if($payroll->status !== 'paid')
                                                <form action="{{ route('deduction.remove', $deduction) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to remove this deduction?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900">Remove</button>
                                                </form>
                                            @else
                                                <span class="text-gray-400">Locked</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
