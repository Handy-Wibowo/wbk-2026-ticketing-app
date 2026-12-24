@props([
    'title' => null,
    'kicker' => 'Akun BengTix',
    'heading' => 'Selamat datang',
    'sub' => null,
    'quote' => 'Amankan tiketmu, tanpa ribet.',
    'quoteSub' => 'Pilih event favorit, checkout dalam hitungan detik, dan semua pesanan tercatat rapi di riwayat pembelian.',
])

@php
    $asideImage = \App\Models\Event::with('tikets')
        ->withMin('tikets', 'harga')
        ->whereHas('tikets', fn ($query) => $query->where('stok', '>', 0))
        ->orderBy('tanggal_waktu')
        ->first();
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ? $title . ' — BengTix' : 'BengTix' }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Golos+Text:wght@400;500;600&family=National+Park:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        @vite(['resources/css/daisy.css', 'resources/css/site.css', 'resources/js/site.js'])
    </head>
    <body class="bt-body">
        <main class="bt-auth">
            {{-- Form side --}}
            <section class="bt-auth__panel">
                <div class="bt-auth__top">
                    <a href="{{ route('home') }}" class="bt-nav__logo" aria-label="BengTix — Beranda">
                        <img src="{{ asset('assets/images/logo_bengkod.svg') }}" alt="BengTix">
                    </a>
                    <a href="{{ route('home') }}" class="bt-auth__back">
                        <x-user.icon name="left" />
                        Beranda
                    </a>
                </div>

                <div class="bt-auth__form">
                    <p class="bt-kicker">{{ $kicker }}</p>
                    <h1 class="bt-auth__title">{{ $heading }}</h1>
                    @if ($sub)
                        <p class="bt-auth__sub">{{ $sub }}</p>
                    @endif

                    {{ $slot }}
                </div>
            </section>

            {{-- Visual side --}}
            <aside class="bt-auth__aside" aria-hidden="true">
                <div class="bt-auth__aside-bg">
                    <img src="{{ $asideImage?->imageUrl() ?? asset('images/konser.jpeg') }}" alt="">
                </div>
                <div class="bt-auth__aside-shade"></div>

                <p class="bt-auth__aside-tag">
                    <span class="bt-dot" aria-hidden="true"></span>
                    {{ $asideImage?->judul ?? 'Event terdekat' }}
                </p>

                <div class="bt-auth__quote">
                    <h2>{{ $quote }}</h2>
                    <p>{{ $quoteSub }}</p>
                    <div class="bt-auth__points">
                        <span class="bt-auth__point"><x-user.icon name="ticket" /> Tanpa pembayaran</span>
                        <span class="bt-auth__point"><x-user.icon name="check" /> Stok real-time</span>
                        <span class="bt-auth__point"><x-user.icon name="history" /> Riwayat tersimpan</span>
                    </div>
                </div>
            </aside>
        </main>
    </body>
</html>
