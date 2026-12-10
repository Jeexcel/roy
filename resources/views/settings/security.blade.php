<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Security Settings') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if (session('success'))
                    <div class="mb-4 text-green-600">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('settings.security.update') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="google_analytics_property_id" class="block text-sm font-medium text-gray-700">Google Analytics Property ID</label>
                        <input type="text" name="google_analytics_property_id" id="google_analytics_property_id" value="{{ old('google_analytics_property_id', $googleAnalyticsPropertyId) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200" required>
                        <p class="mt-2 text-sm text-gray-500">Enter your Google Analytics Property ID in the format: properties/123456789</p>
                    </div>
                    <button type="submit" class="mt-4 bg-blue-600 text-white px-4 py-2 rounded">Save Settings</button>
                </form>
                  <div class="mb-4">
                        <label for="google_analytics_property_id" class="block text-sm font-medium text-gray-700">Paystack</label>
                        <input type="text" name="google_analytics_property_id" id="google_analytics_property_id" value="" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200" required>
                        <p class="mt-2 text-sm text-gray-500">Enter your Paystack Secret Key</p>
                    </div>
                    <button type="submit" class="mt-4 bg-blue-600 text-white px-4 py-2 rounded">Save S</button>
                      <div class="mb-4">
                        <label for="google_analytics_property_id" class="block text-sm font-medium text-gray-700">Paystack</label>
                        <input type="text" name="google_analytics_property_id" id="google_analytics_property_id" value="" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200" required>
                        <p class="mt-2 text-sm text-gray-500">Paystack Public Key</p>
                    </div>
                    <button type="submit" class="mt-4 bg-blue-600 text-white px-4 py-2 rounded">Save Settings</button>
                      <div class="mb-4">
                        <label for="google_analytics_property_id" class="block text-sm font-medium text-gray-700">Paypal</label>
                        <input type="text" name="google_analytics_property_id" id="google_analytics_property_id" value="" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200" required>
                        <p class="mt-2 text-sm text-gray-500">Paypac IP</p>
                    </div>
                    <button type="submit" class="mt-4 bg-blue-600 text-white px-4 py-2 rounded">Save Settings</button>
            </div>
        </div>
    </div>
</x-app-layout>