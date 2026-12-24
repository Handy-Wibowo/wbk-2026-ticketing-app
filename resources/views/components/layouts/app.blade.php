<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? config('app.name', 'BengTix') }}</title>

        <!-- Fonts: National Park (display) + Golos Text (body) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Golos+Text:wght@400;500;600&family=National+Park:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Assets -->
        @vite(['resources/css/daisy.css', 'resources/css/site.css', 'resources/js/site.js'])
    </head>
    <body class="bt-body">
        <a class="bt-sr-only" href="#main">Lewati ke konten</a>

        @include('components.user.navigation')

        <main id="main">
            {{ $slot }}
        </main>

        @include('components.user.footer')

        @if (session('success'))
            <div class="bt-toast" data-toast role="status">
                <x-user.icon name="check" />
                <span>{{ session('success') }}</span>
            </div>
        @endif
    </body>
</html>
