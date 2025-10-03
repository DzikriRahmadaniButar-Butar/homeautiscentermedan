<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            /* Custom scrollbar */
            ::-webkit-scrollbar {
                width: 8px;
            }
            
            ::-webkit-scrollbar-track {
                background: rgba(30, 58, 138, 0.3);
            }
            
            ::-webkit-scrollbar-thumb {
                background: #84cc16;
                border-radius: 4px;
            }
            
            ::-webkit-scrollbar-thumb:hover {
                background: #65a30d;
            }

            /* Animation untuk input focus */
            input:focus {
                animation: pulse 0.5s ease-in-out;
            }

            @keyframes pulse {
                0%, 100% {
                    box-shadow: 0 0 0 0 rgba(132, 204, 22, 0.7);
                }
                50% {
                    box-shadow: 0 0 0 6px rgba(132, 204, 22, 0);
                }
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-br from-blue-900 via-blue-800 to-slate-900">
            <!-- Logo -->
            <div>
                <a href="/">
                    <div class="h-32 w-32 rounded-2xl bg-white flex items-center justify-center shadow-lg shadow-lime-500/50 transform hover:scale-110 transition-transform duration-300">
                        <img src="{{ asset('logo.png') }}" class="h-24 w-auto fill-current text-gray-800 dark:text-gray-200" alt="Logo Home Autis Center Medan">
                    </div>
                </a>
            </div>

            <!-- Card Container -->
            <div class="w-full sm:max-w-md mt-6 px-8 py-8 bg-white/10 backdrop-blur-lg shadow-2xl overflow-hidden sm:rounded-2xl border border-white/20">
                {{ $slot }}
            </div>

            <!-- Footer -->
            <div class="mt-6 text-center">
                <p class="text-xs text-blue-300">
                    © {{ date('Y') }}
                </p>
            </div>
        </div>
    </body>
</html>