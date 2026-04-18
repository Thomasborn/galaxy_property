@extends('layouts.app')

@section('title', 'Process Payment')

@section('content')
<div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-xl">
    <h2 class="text-xl font-bold mb-6">Process Payment for Payroll #{{ $payroll->id }}</h2>
    <form method="POST" action="{{ route('payroll.process', $payroll) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        <div>
            <label for="proof" class="block text-sm font-medium">Upload Payment Proof</label>
            <input type="file" id="proof" name="proof" class="mt-1 block w-full text-sm text-gray-500 dark:text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:bg-blue-50 dark:file:bg-blue-900 file:text-blue-700 dark:file:text-blue-300 hover:file:bg-blue-100 dark:hover:file-bg-blue-800" required>
            @error('proof')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>
        <button type="submit" class="btn bg-blue-600 text-white px-6 py-2 rounded-lg">Submit Payment</button>
    </form>
</div>
@endsection