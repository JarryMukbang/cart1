<div class="relative group">
    <a href="{{ route('cart.index') }}" class="flex items-center space-x-1">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-600 dark:text-gray-300 group-hover:text-black dark:group-hover:text-white transition-colors duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
        </svg>
        @if(session('cart_count'))
            <span class="absolute -top-2 -right-2 w-5 h-5 bg-black dark:bg-white text-white dark:text-black text-xs font-light rounded-full flex items-center justify-center">
                {{ session('cart_count') }}
            </span>
        @endif
    </a>
</div>