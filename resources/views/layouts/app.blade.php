<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Benevoles Pro') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-['Manrope'] antialiased">
        <div class="app-shell">
            @include('layouts.navigation')

            @isset($header)
                <header class="page-frame pt-8">
                    <div class="surface-panel px-6 py-5 sm:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main class="pb-12">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
