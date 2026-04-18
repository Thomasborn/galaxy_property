@extends('layouts.app')

@section('title', 'Create Payroll Request')

@section('content')
<div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-xl">
    <h2 class="text-xl font-bold mb-6">Create Payroll Request</h2>
    <form method="POST" action="{{ route('payroll.calculate') }}" id="payroll-form" class="space-y-6">
        @csrf
        <div>
            <label for="employee_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Employee</label>
            <select id="employee_id" name="employee_id" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300">
                @foreach($employees as $employee)
                    <option value="{{ $employee->id }}" {{ old('employee_id', $employee_id ?? '') == $employee->id ? 'selected' : '' }}>
                        {{ $employee->name }}
                    </option>
                @endforeach
            </select>
            @error('employee_id')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="salary" class="block text-sm font-medium">Salary</label>
            <input type="number" id="salary" name="salary" value="{{ old('salary', $salary ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300" required>
            @error('salary')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="bonus" class="block text-sm font-medium">Bonus</label>
            <input type="number" id="bonus" name="bonus" value="{{ old('bonus', $bonus ?? '') }}" class="mt-1 block w-full rounded-md rounded-border-gray-400 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300" required>
            @error('bonus')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>
        <button type="submit" class="btn bg-blue-600 text-white px-6 py-2 rounded-lg">Calculate</button>
    </form>

    @if(isset($pph_tax))
        <div class="mt-6 p-6 bg-gray-50 dark:bg-gray-700 rounded-lg">
            <h3 class="text-lg font-semibold mb-4">Calculation Results</h3>
            <p class="mb-2">PPh21 Tax: <span class="font-bold">{{ number_format($pph_tax, 2) }}</span></p>
            <p class="mb-4">Net Salary: <span class="font-bold">{{ number_format($net_salary, 2) }}</span></p>
            <form method="POST" action="{{ route('payroll.store') }}">
                @csrf
                <input type="hidden" name="employee_id" value="{{ $employee_id }}">
                <input type="hidden" name="salary" value="{{ $salary }}">
                <input type="hidden" name="bonus" value="{{ $bonus }}">
                <button type="submit" class="btn bg-green-600 text-white px-6 py-2 rounded-lg">Submit Request</button>
            </form>
        </div>
    @endif
</div>
@endsection