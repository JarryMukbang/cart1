<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=outfit:300,400,500&display=swap" rel="stylesheet" />

        <!-- Tailwind CSS via CDN -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                darkMode: 'media',
                theme: {
                    fontFamily: {
                        'sans': ['Outfit', 'sans-serif'],
                    },
                }
            }
        </script>
    </head>
    <body class="font-sans antialiased selection:bg-black selection:text-white dark:selection:bg-white dark:selection:text-black">
        <div class="min-h-screen bg-gray-50 dark:bg-black">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white dark:bg-gray-800 shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>

            {{-- Toast / flash notification --}}
            <div aria-live="polite" class="fixed inset-0 flex items-end px-4 py-6 pointer-events-none sm:p-6 z-50">
                <div class="w-full flex flex-col items-center space-y-4 sm:items-end">
                    @if(session('success'))
                        <div id="toast" class="max-w-sm w-full bg-white dark:bg-gray-800 shadow-lg rounded-lg pointer-events-auto ring-1 ring-black ring-opacity-5 overflow-hidden transform translate-y-4 opacity-0 transition-all duration-300">
                            <div class="p-4">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <svg class="h-6 w-6 text-black dark:text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                    <div class="ml-3 w-0 flex-1 pt-0.5">
                                        <p class="text-sm font-medium text-black dark:text-white">Success</p>
                                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">{{ session('success') }}</p>
                                    </div>
                                    <div class="ml-4 flex-shrink-0 flex">
                                        <button id="toast-close" class="inline-flex text-gray-600 dark:text-gray-300 hover:text-black dark:hover:text-white">
                                            <span class="sr-only">Close</span>
                                            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            @if(session('success'))
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        const toast = document.getElementById('toast');
                        if (!toast) return;
                        // show
                        requestAnimationFrame(() => {
                            toast.classList.remove('translate-y-4','opacity-0');
                            toast.classList.add('translate-y-0','opacity-100');
                        });

                        // auto-hide after 3 seconds
                        const hide = () => {
                            toast.classList.remove('translate-y-0','opacity-100');
                            toast.classList.add('translate-y-4','opacity-0');
                        };
                        const timer = setTimeout(hide, 3000);

                        // close button
                        const closeBtn = document.getElementById('toast-close');
                        if (closeBtn) closeBtn.addEventListener('click', () => { clearTimeout(timer); hide(); });
                    });
                </script>
            @endif
        </div>
    </body>
</html>
