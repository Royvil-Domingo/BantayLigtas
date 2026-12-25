<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') |@endif BantayLigtas</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
    {{-- Skip link: first focusable element, bypasses the sidebar --}}
    <a href="#main-content" data-nav-inert
       class="sr-only focus:not-sr-only focus:fixed focus:left-3 focus:top-3 focus:z-50 focus:rounded-md focus:bg-navy-900 focus:px-4 focus:py-2 focus:text-sm focus:font-medium focus:text-white">
        Skip to main content
    </a>

    @include('partials.sidebar')

    {{-- Everything beside the sidebar. Marked inert while the mobile drawer is open. --}}
    <div data-nav-inert class="flex min-h-screen min-w-0 flex-col lg:pl-64">
        @include('partials.topbar')

        <main id="main-content" tabindex="-1" class="flex-1 focus:outline-none">
            <div class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                @include('partials.flash')

                @yield('content')
            </div>
        </main>

        <footer class="border-t border-line bg-surface px-4 py-3 text-xs text-ink-muted sm:px-6 lg:px-8">
            BantayLigtas &middot; Development preview. Features are incomplete and no operational data is shown.
        </footer>
    </div>
</body>
</html>