<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'D-EduCore') }} &mdash; Smart Learning &amp; Online Examination Platform</title>

        <!-- Fonts -->
        <link rel="stylesheet" href="{{ asset('fonts/Inter/inter.css') }}" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="flex min-h-screen flex-col items-center bg-slate-100 pt-6 dark:bg-slate-900 sm:justify-center sm:pt-0">
            <div class="flex flex-col items-center">
                <a href="/" class="flex items-center gap-2.5">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-600 text-xl font-bold text-white shadow">D</div>
                    <span class="text-xl font-bold tracking-tight text-slate-900 dark:text-slate-100">D-EduCore</span>
                </a>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Smart Learning &amp; Online Examination Platform</p>
            </div>

            <div class="mt-6 w-full overflow-hidden bg-white px-6 py-4 shadow-md dark:bg-slate-800 sm:max-w-md sm:rounded-lg">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
