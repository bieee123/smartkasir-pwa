<x-guest-layout>
    <div class="min-h-screen flex flex-col items-center justify-center bg-gray-100">
        <div class="max-w-md w-full bg-white shadow-lg rounded-lg p-8 text-center">
            <!-- Offline Icon -->
            <div class="mb-6">
                <svg class="w-24 h-24 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                        d="M18.364 5.636a9 9 0 010 12.728m0-12.728a9 9 0 00-12.728 0m12.728 0L12 12m0 0l-6.364 6.364M12 12V4m0 8l6.364 6.364" />
                </svg>
            </div>

            <!-- Title -->
            <h1 class="text-2xl font-bold text-gray-800 mb-2">
                You're Offline
            </h1>

            <!-- Message -->
            <p class="text-gray-600 mb-6">
                It looks like you've lost your internet connection. 
                Some features may not be available until you're back online.
            </p>

            <!-- Suggestions -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <h2 class="text-sm font-semibold text-blue-800 mb-2">What you can do:</h2>
                <ul class="text-sm text-blue-700 text-left space-y-1">
                    <li>• Check your internet connection</li>
                    <li>• Try refreshing the page</li>
                    <li>• View cached data from previous visits</li>
                </ul>
            </div>

            <!-- Action Button -->
            <button 
                onclick="window.location.reload()" 
                class="w-full bg-indigo-600 text-white py-3 px-4 rounded-lg hover:bg-indigo-700 transition duration-200 font-medium"
            >
                Try Again
            </button>

            <!-- Back to Dashboard -->
            @auth
                <a href="{{ route('dashboard') }}" 
                   class="mt-4 inline-block text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                    Back to Dashboard
                </a>
            @endauth
        </div>

        <!-- Footer -->
        <p class="mt-8 text-gray-500 text-sm">
            SmartKasir POS System
        </p>
    </div>
</x-guest-layout>
