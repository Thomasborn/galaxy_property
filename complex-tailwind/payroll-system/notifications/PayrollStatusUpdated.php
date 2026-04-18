<?php

namespace App\Models\Notifications;

use App\Models\PayrollRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\BroadcastMessage;

class PayrollStatusUpdated extends Notification implements ShouldQueue
{
    use Queueable;

    protected $payrollRequest;

    public function __construct(PayrollRequest $payrollRequest)
    {
        $this->payrollRequest = $payrollRequest;
    }

    public function via($notifiable): array
    {
        return ['mail', 'database', 'broadcast'];
    }

    public function toMail($notifiable): \Illuminate\Notifications\Messages\MailMessage
    {
        return (new \MailMessage)
            ->subject('Payroll Request Status Updated')
            ->line("Payroll request #{$this->payrollRequest->id} has been updated to status: {$this->payrollRequest->status}.")
            ->action('View Details', url('/payroll/'. $this->payrollRequest->id))
            ->line('Thank you for using our payroll system!');
        );
    }

    public function toArray($notifiable): array
    {
        return [
            'payroll_id' => $this->payrollRequest->id,
            'status' => $this->payrollRequest->status,
            'message' => "Payroll #{$this->payrollRequest->id} is now {$this->payrollRequest->status}",
        ];
    }

    public function toBroadcast($notifiable): \BroadcastMessage
    {
        return new BroadcastMessage($this->toArray($notifiable));
    }
}
```

#### Step 9: Views
Create modern, accessible UI with Flowbite components and dark mode.

<xaiArtifact artifact_id="95f326c9-3698-4f02-b419-9bd71feadc53" artifact_version_id="43a093a8-0469-4db3-a731-f97479a337f4" title="app_layout.blade.php" contentType="text/x-php">
<!DOCTYPE html>
<html lang="en" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" x-bind:class="darkMode ? 'dark' : ''">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Payroll System</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="{{ asset('node_modules/flowbite/dist/flowbite.min.js') }}"></script>
    @vite(['resources/js/app.js'])
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-blue-600 dark:bg-blue-800 text-white p-4 shadow">
        <div class="container mx-auto flex justify-between">
            <a href="{{ route('dashboard') }}" class="text-xl font-bold">Payroll System</a>
            <div class="flex items-center space-x-4">
                @auth
                    <span class="text-sm">{{ Auth::user()->name }} ({{ Auth::user()->getRoleNames()->first() }})</span>
                    <button @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode)" class="p-2 rounded">
                        <svg x-bind:class="darkMode ? 'hidden' : 'block'" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="..." /> <!-- Sun icon -->
                        </svg>
                        <svg x-bind:class="darkMode ? 'block' : 'hidden'" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="..." /> <!-- Moon icon -->
                        </svg>
                    </button>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-white hover:underline">Logout</button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mx-auto p-6">
        @if (session('success'))
            <div class="bg-green-100 dark:bg-green-800 text-green-700 dark:text-green-200 p-4 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        <div class="flex">
            <!-- Sidebar -->
            <aside class="w-64 bg-gray-200 dark:bg-gray-700 p-4 rounded-lg mr-4 hidden lg:block">
                <ul>
                    <li><a href="{{ route('payroll.index') }}" class="block p-2 hover:bg-gray-300 dark:hover:bg-gray-600 rounded">Dashboard</a>
                    @if(auth()->user()->hasPermissionTo('create-payroll'))
                        <li><a href="{{ route('payroll.create') }}" class="block p-2 hover:bg-400 dark:hover:bg-gray-600 rounded">Create Payroll</a></li>
                    @endif
                    @if(auth()->user()->hasRole('Director'))
                        <li><a href="{{ route('payroll.export') }}" class="block p-2 hover:bg-gray-300 dark:hover:bg-gray-600 rounded">Export Report</a></li>
                    @endif
                </ul>
            </aside>
            <!-- Content -->
            <main class="flex-1">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Notification Modal -->
    <div id="notification-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg">
            <h3 class="text-lg font-semibold">Notifications</h3>
            <ul id="notification-list" class="mt-4"></ul>
            <button class="mt-4 bg-blue-600 text-white px-4 py-2 rounded" onclick="closeModal()">Close</button>
        </div>
    </div>

    <script>
        Echo.private(`user-notification.${userId}`)
            .listen('PayrollStatusUpdated', (e) => {
                const list = document.getElementById('notification-list');
                const li = document.createElement('li');
                li.textContent = e.message;
                list.appendChild(li);
                document.getElementById('notification-modal').classList.remove('hidden');
            });

        function closeModal() {
            document.getElementById('notification-modal').classList.add('hidden');
        }
    </script>
</body>
</html>