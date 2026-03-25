<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Payroll') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('payroll.update', $payroll) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <!-- Payroll Info -->
                        <div class="bg-gray-50 p-4 rounded-lg mb-6">
                            <h4 class="text-sm font-medium text-gray-900 mb-3">Payroll Information</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm"><span class="font-medium">Payroll ID:</span> {{ $payroll->payroll_id }}</p>
                                    <p class="text-sm"><span class="font-medium">Employee:</span> {{ $payroll->employee->full_name }}</p>
                                </div>
                                <div>
                                    <p class="text-sm"><span class="font-medium">Period:</span> {{ $payroll->period_start }} - {{ $payroll->period_end }}</p>
                                    <p class="text-sm"><span class="font-medium">Status:</span> 
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                            {{ $payroll->status == 'paid' ? 'bg-green-100 text-green-800' : 
                                               ($payroll->status == 'processed' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800') }}">
                                            {{ ucfirst($payroll->status) }}
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Overtime Hours -->
                            <div>
                                <label for="overtime_hours" class="block text-sm font-medium text-gray-700">Overtime Hours</label>
                                <input type="number" id="overtime_hours" name="overtime_hours" value="{{ old('overtime_hours', $payroll->overtime_hours) }}" step="0.5" min="0"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm @error('overtime_hours') border-red-500 @enderror">
                                @error('overtime_hours')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Overtime Rate -->
                            <div>
                                <label for="overtime_rate" class="block text-sm font-medium text-gray-700">Overtime Rate (per hour)</label>
                                <input type="number" id="overtime_rate" name="overtime_rate" value="{{ old('overtime_rate', $payroll->overtime_rate) }}" step="0.01" min="0"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm @error('overtime_rate') border-red-500 @enderror">
                                @error('overtime_rate')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Notes -->
                            <div class="md:col-span-2">
                                <label for="notes" class="block text-sm font-medium text-gray-700">Notes</label>
                                <textarea id="notes" name="notes" rows="3"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm @error('notes') border-red-500 @enderror">{{ old('notes', $payroll->notes) }}</textarea>
                                @error('notes')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Current Calculation Preview -->
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                            <h4 class="text-sm font-medium text-blue-900 mb-3">Current Calculation</h4>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <p class="text-sm"><span class="font-medium">Basic Salary:</span> ₱{{ number_format($payroll->basic_salary, 2) }}</p>
                                    <p class="text-sm"><span class="font-medium">Overtime Pay:</span> ₱{{ number_format($payroll->overtime_pay, 2) }}</p>
                                </div>
                                <div>
                                    <p class="text-sm"><span class="font-medium">Gross Pay:</span> ₱{{ number_format($payroll->gross_pay, 2) }}</p>
                                    <p class="text-sm"><span class="font-medium">Total Deductions:</span> ₱{{ number_format($payroll->total_deductions, 2) }}</p>
                                </div>
                                <div>
                                    <p class="text-lg font-bold text-blue-800">Net Pay:</p>
                                    <p class="text-lg font-bold text-blue-800">₱{{ number_format($payroll->net_pay, 2) }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end">
                            <a href="{{ route('payroll.show', $payroll) }}" class="mr-4 inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 focus:outline-none focus:border-gray-400 focus:ring ring-gray-200 disabled:opacity-25 transition ease-in-out duration-150">
                                Cancel
                            </a>
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
                                Update Payroll
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
