<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Payroll System')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 dark:bg-gray-900 font-sans antialiased">
    <nav class="bg-white dark:bg-gray-800 shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex">
                    <div class="flex-shrink-0 flex items-center">
                        <a href="{{ route('home') }}" class="text-xl font-bold text-gray-800 dark:text-white">Payroll System</a>
                    </div>
                    <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
                        @auth
                            <a href="{{ route('dashboard') }}" class="border-b-2 {{ Route::currentRouteName() === 'dashboard' ? 'border-blue-500 text-gray-900 dark:text-white' : 'border-transparent text-gray-500 dark:text-gray-300 hover:border-blue-500 hover:text-gray-700 dark:hover:text-white' }} inline-flex items-center px-1 pt-1 text-sm font-medium">Dashboard</a>
                            @if(auth()->user()->hasPermissionTo('create-payroll'))
                                <a href="{{ route('payroll.create') }}" class="border-b-2 {{ Route::currentRouteName() === 'payroll.create' ? 'border-blue-500 text-gray-900 dark:text-white' : 'border-transparent text-gray-500 dark:text-gray-300 hover:border-blue-500 hover:text-gray-700 dark:hover:text-white' }} inline-flex items-center px-1 pt-1 text-sm font-medium">Create Payroll</a>
                            @endif
                            <a href="{{ route('payroll.index') }}" class="border-b-2 {{ Route::currentRouteName() === 'payroll.index' ? 'border-blue-500 text-gray-900 dark:text-white' : 'border-transparent text-gray-500 dark:text-gray-300 hover:border-blue-500 hover:text-gray-700 dark:hover:text-white' }} inline-flex items-center px-1 pt-1 text-sm font-medium">Payroll List</a>
                            @if(auth()->user()->hasPermissionTo('export-payroll'))
                                <a href="{{ route('payroll.export') }}" class="border-b-2 {{ Route::currentRouteName() === 'payroll.export' ? 'border-blue-500 text-gray-900 dark:text-white' : 'border-transparent text-gray-500 dark:text-gray-300 hover:border-blue-500 hover:text-gray-700 dark:hover:text-white' }} inline-flex items-center px-1 pt-1 text-sm font-medium">Export Payroll</a>
                            @endif
                        @endauth
                        @guest
                            <a href="{{ route('login') }}" class="border-b-2 {{ Route::currentRouteName() === 'login' ? 'border-blue-500 text-gray-900 dark:text-white' : 'border-transparent text-gray-500 dark:text-gray-300 hover:border-blue-500 hover:text-gray-700 dark:hover:text-white' }} inline-flex items-center px-1 pt-1 text-sm font-medium">Login</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="border-b-2 {{ Route::currentRouteName() === 'register' ? 'border-blue-500 text-gray-900 dark:text-white' : 'border-transparent text-gray-500 dark:text-gray-300 hover:border-blue-500 hover:text-gray-700 dark:hover:text-white' }} inline-flex items-center px-1 pt-1 text-sm font-medium">Register</a>
                            @endif
                        @endguest
                    </div>
                </div>
                <div class="hidden sm:ml-6 sm:flex sm:items-center">
                    @auth
                        <div class="ml-3 relative">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="text-gray-500 dark:text-gray-300 hover:text-gray-700 dark:hover:text-white px-3 py-2 rounded-md text-sm font-medium">Logout</button>
                            </form>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        @yield('content')
    </main>
</body>
</html>
