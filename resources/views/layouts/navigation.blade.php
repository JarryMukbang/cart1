<nav class="bg-white dark:bg-black border-b border-gray-100 dark:border-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex">
                <!-- Logo/Home -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ url('/') }}" class="text-black dark:text-white text-2xl font-light tracking-wider">
                        STORE
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:ml-10 sm:flex items-center">
                    <a href="{{ url('/') }}" class="text-sm uppercase tracking-wider text-gray-600 dark:text-gray-300 hover:text-black dark:hover:text-white transition-colors duration-300">
                        Products
                    </a>
                </div>
            </div>

            <!-- Right Side -->
            <div class="flex items-center">
                <x-cart-icon />
            </div>
        </div>
    </div>
</nav>
