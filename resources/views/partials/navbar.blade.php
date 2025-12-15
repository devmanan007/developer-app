<nav class="bg-white dark:bg-gray-800 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <a href="{{ route('home') }}" class="flex items-center">
                    {{-- Primary logo: PHP-themed. If you want Tech-themed, replace with images/logo-tech.svg --}}
                    <img src="{{ asset('images/logo-php.svg') }}" alt="{{ config('app.name') }}" class="h-8 w-8 mr-3" />
                    <span class="text-xl font-bold">{{ config('app.name') }}</span>
                </a>
            </div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('home') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600">Home</a>
                <a href="{{ route('about') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600">About</a>
                <a href="{{ route('projects.index') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600">Projects</a>
                <a href="{{ route('skills') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600">Skills</a>
                <a href="{{ route('contact') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600">Contact</a>
                <button onclick="toggleDarkMode()" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                    <span class="dark:hidden">🌙</span>
                    <span class="hidden dark:inline">☀️</span>
                </button>
            </div>
        </div>
    </div>
</nav>

