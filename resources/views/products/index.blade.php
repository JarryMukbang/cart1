<x-app-layout>
<div class="py-12 bg-gray-100 dark:bg-black">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-12 text-center">
            <h1 class="text-4xl font-light mb-2 text-black dark:text-white">Our Products</h1>
            <div class="w-20 h-0.5 bg-black dark:bg-white mx-auto"></div>
        </div>

        <div class="bg-white dark:bg-gray-900 p-8 sm:p-12 rounded-3xl shadow-sm">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @php
                    // lightweight list of phone descriptions to attach to products
                    $phoneDescriptions = [
                        'Flagship-style 6.7" display, triple camera array and long-lasting battery.',
                        'Compact 5.8" phone with exceptional camera and fast charging.',
                        'Mid-range performer with OLED screen and 120Hz refresh rate.',
                        'Budget-friendly phone with sturdy build and reliable battery life.',
                        'Pro model with advanced optics and premium materials.',
                        'All-rounder handset with great value and strong performance.'
                    ];
                @endphp

                @foreach ($products as $product)
                    @php
                        $idx = $loop->index;
                        $desc = $phoneDescriptions[$idx % count($phoneDescriptions)];
                        // unique placeholder image per product
                        $imgUrl = "https://picsum.photos/seed/phone{$product->id}/800/600";
                    @endphp

                    <div class="group relative overflow-hidden border border-gray-100 dark:border-gray-800 bg-white dark:bg-gray-900 rounded-xl">
                        <div class="p-0">
                            <div class="h-44 bg-gray-100 dark:bg-gray-800 w-full flex items-center justify-center overflow-hidden">
                                <img src="{{ $imgUrl }}" alt="{{ $product->name }} image" class="object-cover w-full h-full">
                            </div>
                            <div class="p-8 transition-all duration-300 hover:bg-gray-50 dark:hover:bg-gray-800">
                                <h2 class="text-xl font-light mb-3 text-black dark:text-white">{{ $product->name }}</h2>
                                <p class="text-gray-600 dark:text-gray-400 mb-6 text-sm">{{ $desc }}</p>
                                <div class="flex justify-between items-center">
                                    <span class="text-2xl font-light text-black dark:text-white">${{ number_format($product->price, 2) }}</span>
                                    <form action="{{ route('cart.add') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <button type="submit" 
                                            class="bg-black dark:bg-white text-white dark:text-black border border-black dark:border-white 
                                                   hover:bg-white hover:text-black dark:hover:bg-black dark:hover:text-white
                                                   transition-all duration-300 py-2 px-6 text-sm uppercase tracking-wider">
                                            Add to Cart
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
            </div>
        </div>
    </div>
</div>
</x-app-layout>