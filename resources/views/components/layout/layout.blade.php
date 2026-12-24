@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ? $title . ' — Idea' : 'Idea — Capture your thoughts' }}</title>
    <meta name="theme-color" content="#0d0d10">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background bg-studio text-foreground flex min-h-dvh flex-col antialiased">
    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-full focus:bg-primary focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-primary-foreground">
        Skip to content
    </a>

    <x-layout.nav />

    <main id="main-content" class="mx-auto w-full max-w-7xl flex-1 px-5 sm:px-6 lg:px-8">
        {{ $slot }}
    </main>

    <footer class="mt-20 border-t border-border/60">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 px-5 py-6 text-xs text-muted-foreground sm:flex-row sm:px-6 lg:px-8">
            <div class="flex items-center gap-2.5">
                <img src="{{ asset('Images/idea_white_no_bg.png') }}" alt="Idea" class="h-4 w-auto opacity-65">
                <span class="text-border-strong">/</span>
                <span>A quiet space to turn sparks into finished plans.</span>
            </div>
            <p class="tabular-nums">&copy; {{ date('Y') }} Idea</p>
        </div>
    </footer>

    <x-layout.flash />
</body>
</html>
