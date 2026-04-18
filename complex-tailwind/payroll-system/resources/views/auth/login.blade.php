@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-xl max-w-md mx-auto">
    <h2 class="text-xl font-bold mb-6 text-center">Login</h2>
    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300" required autofocus>
            @error('email')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Password</label>
            <input type="password" id="password" name="password" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300" required>
            @error('password')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>
        <div class="flex items-center">
            <input type="checkbox" id="remember" name="remember" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
            <label for="remember" class="ml-2 block text-sm text-gray-900 dark:text-gray-300">Remember me</label>
        </div>
        <button type="submit" class="w-full bg-blue-600 text-white px-6 py-2 rounded-lg">Login</button>
        <div class="text-sm text-center">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-blue-600 dark:text-blue-400 hover:underline">Forgot your password?</a>
            @endif
        </div>
        @if (Route::has('register'))
            <div class="text-sm text-center">
                <a href="{{ route('register') }}" class="text-blue-600 dark:text-blue-400 hover:underline">Need an account? Register</a>
            </div>
        @endif
    </form>
</div>
@endsection
