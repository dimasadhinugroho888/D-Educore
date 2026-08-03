<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'D-EduCore') }} &mdash; Smart Learning &amp; Online Examination Platform</title>

        <link rel="preconnect" href="{{ asset('fonts/Inter') }}">
        <link rel="stylesheet" href="{{ asset('fonts/Inter/inter.css') }}">

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="h-full bg-slate-50 text-slate-900 antialiased dark:bg-slate-900 dark:text-slate-100">
        <div class="flex min-h-full flex-col">
            <!-- Navbar -->
            <header class="border-b border-slate-200 bg-white/80 backdrop-blur dark:border-slate-800 dark:bg-slate-900/80">
                <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6">
                    <div class="flex items-center gap-2.5">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-600 font-bold text-white">D</div>
                        <span class="text-lg font-bold tracking-tight">D-EduCore</span>
                    </div>
                    <nav class="flex items-center gap-3">
                        @auth
                            <a href="{{ route('home') }}" class="btn-primary">Go to Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="btn-secondary">Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn-primary">Register</a>
                            @endif
                        @endauth
                    </nav>
                </div>
            </header>

            <!-- Hero -->
            <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-16 sm:px-6">
                <div class="text-center">
                    <span class="badge bg-indigo-100 text-indigo-700 dark:bg-indigo-900 dark:text-indigo-200">Smart Learning Platform</span>
                    <h1 class="mt-4 text-4xl font-extrabold tracking-tight sm:text-5xl">
                        D-EduCore
                    </h1>
                    <p class="mx-auto mt-4 max-w-2xl text-lg text-slate-600 dark:text-slate-300">
                        A smart learning and online examination platform. Access your classes, take exams, track attendance,
                        and review your performance &mdash; all in one place.
                    </p>
                    <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                        @auth
                            <a href="{{ route('home') }}" class="btn-primary">Open My Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="btn-primary">Get Started</a>
                        @endauth
                    </div>
                </div>

                <!-- Feature cards -->
                <div class="mt-16 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-100 text-indigo-600 dark:bg-indigo-900 dark:text-indigo-300">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            </div>
                            <h3 class="font-semibold">Lessons &amp; Materials</h3>
                            <p class="mt-1 text-sm text-slate-500">Slide-based lessons, class files, and syllabi organized by subject.</p>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-100 text-emerald-600 dark:bg-emerald-900 dark:text-emerald-300">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <h3 class="font-semibold">Online Exams</h3>
                            <p class="mt-1 text-sm text-slate-500">Timed MCQ, true/false, and essay exams with instant auto-grading.</p>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-lg bg-amber-100 text-amber-600 dark:bg-amber-900 dark:text-amber-300">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <h3 class="font-semibold">Attendance Tracking</h3>
                            <p class="mt-1 text-sm text-slate-500">Mark attendance with access codes and review your history.</p>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-lg bg-cyan-100 text-cyan-600 dark:bg-cyan-900 dark:text-cyan-300">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                            </div>
                            <h3 class="font-semibold">Performance Reports</h3>
                            <p class="mt-1 text-sm text-slate-500">Detailed exam results, scores, and class-wide analytics.</p>
                        </div>
                    </div>
                </div>
            </main>

            <footer class="border-t border-slate-200 py-6 dark:border-slate-800">
                <div class="mx-auto max-w-6xl px-4 text-center text-sm text-slate-500 sm:px-6">
                    &copy; {{ date('Y') }} {{ config('app.name') }} &mdash; Smart Learning &amp; Online Examination Platform
                </div>
            </footer>
        </div>
    </body>
</html>
