<x-app-layout>
    <div class="py-12 bg-gray-100 dark:bg-black">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-12 text-center">
                <h1 class="text-4xl font-light mb-2 text-black dark:text-white">Shopping Cart</h1>
                <div class="w-20 h-0.5 bg-black dark:bg-white mx-auto"></div>
            </div>

            <div class="bg-white dark:bg-gray-900 rounded-3xl shadow-sm p-8 sm:p-12">
                @if(count($cartItems) > 0)
                    <div class="space-y-6">
                        <!-- Cart Items -->
                        <div class="divide-y divide-gray-100 dark:divide-gray-800">
                            @foreach($cartItems as $item)
                                <div class="py-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                    <div class="flex-1">
                                        <h3 class="text-xl font-light text-black dark:text-white mb-1">{{ $item['product']->name }}</h3>
                                        <p class="text-gray-600 dark:text-gray-400 text-sm">${{ number_format($item['product']->price, 2) }} each</p>
                                    </div>
                                    <div class="flex items-center gap-6">
                                        <form action="{{ route('cart.update', $item['product']) }}" method="POST" class="flex items-center">
                                            @csrf
                                            @method('PATCH')
                                            <div class="flex items-center border border-gray-200 dark:border-gray-700 rounded-lg">
                                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" 
                                                       class="w-16 py-2 px-3 text-center bg-transparent border-0 text-black dark:text-white focus:ring-0">
                                                <button type="submit" class="px-3 py-2 text-sm text-gray-600 dark:text-gray-400 hover:text-black dark:hover:text-white transition-colors duration-200">
                                                    Update
                                                </button>
                                            </div>
                                        </form>
                                        
                                        <form action="{{ route('cart.remove', $item['product']) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-sm text-gray-600 dark:text-gray-400 hover:text-black dark:hover:text-white transition-colors duration-200">
                                                Remove
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Cart Summary -->
                        <div class="pt-8 mt-8 border-t border-gray-100 dark:border-gray-800">
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
                                <div>
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Total</span>
                                    <span class="block text-3xl font-light text-black dark:text-white">${{ number_format($total, 2) }}</span>
                                </div>
                                <div class="flex gap-4">
                                    <form action="{{ route('cart.clear') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-6 py-3 text-sm border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-400 hover:border-black hover:text-black dark:hover:border-white dark:hover:text-white transition-all duration-200 uppercase tracking-wider">
                                            Clear Cart
                                        </button>
                                    </form>
                                    <button class="px-6 py-3 text-sm bg-black dark:bg-white text-white dark:text-black border border-black dark:border-white hover:bg-white hover:text-black dark:hover:bg-black dark:hover:text-white transition-all duration-200 uppercase tracking-wider">
                                        Checkout
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center py-12">
                        <p class="text-gray-600 dark:text-gray-400 mb-6">Your cart is empty</p>
                        <a href="/" class="inline-block px-6 py-3 text-sm bg-black dark:bg-white text-white dark:text-black border border-black dark:border-white hover:bg-white hover:text-black dark:hover:bg-black dark:hover:text-white transition-all duration-200 uppercase tracking-wider">
                            Continue Shopping
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>