@extends('layouts.app')

@section('title', 'Payroll Dashboard')

@section('content')
<div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Payroll Requests</h1>
        @if(auth()->user()->hasPermissionTo('create-payroll'))
            <a href="{{ route('payroll.create') }}" class="btn bg-blue-600 text-white px-4 py-2 rounded">Create New Request</a>
        @endif
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-blue-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th class="px-6 py-3">ID</th>
                    <th class="px-6 py-3">Employee</th>
                    <th class="px-6 py-3">Salary</th>
                    <th class="px-6 py-3">Bonus</th>
                    <th class="px-6 py-3">PPh21</th>
                    <th class="px-6 py-3">Net</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payrolls as $payroll)
                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                        <td class="px-6 py-4">{{ $payroll->id }}</td>
                        <td class="px-6 py-4">{{ $payroll->employee->name }}</td>
                        <td class="px-6 py-4">{{ number_format($payroll->salary, 2) }}</td>
                        <td class="px-6 py-4">{{ number_format($payroll->bonus, 2) }}</td>
                        <td class="px-6 py-4">{{ number_format($payroll->pph_tax, 2) }}</td>
                        <td class="px-6 py-4">{{ number_format($payroll->net_salary, 2) }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                                  :class="{
                                    'pending': 'bg-blue-100 text-blue-600 dark:bg-blue-600 dark:text-blue-100',
                                    'approved': 'bg-green-100 text-green-600 dark:bg-green-600 dark:text-green-100',
                                    'rejected': 'bg-red-100 text-red-600 dark:bg-red-600 dark:text-red-100',
                                    'paid': 'bg-gray-100 text-gray-600 dark:bg-gray-600 dark:text-gray-100'
                                  }[payroll.status]">
                                {{ $payroll->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($payroll->status === 'pending' && auth()->user()->hasPermissionTo('approve-payroll'))
                                <form action="{{ route('payroll.approve', $payroll) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="btn bg-green-500 text-white px-3 py-1 rounded">Approve</button>
                                </form>
                                <form action="{{ route('payroll.reject', $payroll) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="btn bg-red-500 text-white px-3 py-1 rounded">Reject</button>
                                </form>
                            @elseif($payroll->status === 'approved' && auth()->user()->hasPermissionTo('process-payroll'))
                                <a href="{{ route('payroll.processForm', $payroll) }}" class="btn bg-blue-500 text-white px-3 py-1 rounded">Process</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection