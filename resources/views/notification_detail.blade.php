<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Notification Detail') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="container">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold">Notification Message</h3>
                <p>{{ $notification->message }}</p>
                <p class="mt-4 text-gray-500">Received on: {{ $notification->created_at->format('Y-m-d H:i:s') }}</p>
                <a href="{{ route('guest.notifications', ['email' => $notification->email]) }}" class="mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded">Back to Notifications</a>
            </div>
        </div>
    </div>
</x-app-layout>