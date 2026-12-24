@php
    $searchTerm = request('search', '');
@endphp

<header id="bt-nav" class="bt-nav navbar">
    <div class="bt-nav__start">
        <a href="{{ route('home') }}" class="bt-nav__logo" aria-label="BengTix — Beranda">
            <img src="{{ asset('assets/images/logo_bengkod.svg') }}" alt="BengTix">
        </a>

        <nav class="bt-nav__links" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" class="bt-linkpill {{ request()->routeIs('home') ? 'is-active' : '' }}">Event</a>
            <a href="{{ route('home') }}#cara-pesan" class="bt-linkpill">Cara Pesan</a>
            @auth
                <a href="{{ route('orders.index') }}" class="bt-linkpill {{ request()->routeIs('orders.*') ? 'is-active' : '' }}">Riwayat</a>
            @endauth
        </nav>
    </div>

    <form class="bt-search" method="GET" action="{{ route('home') }}" role="search">
        @if (request()->filled('kategori'))
            <input type="hidden" name="kategori" value="{{ request('kategori') }}">
        @endif
        <label class="bt-sr-only" for="bt-nav-search">Cari event</label>
        <input id="bt-nav-search" type="search" name="search" value="{{ $searchTerm }}" placeholder="Cari event, lokasi...">
        <button type="submit" aria-label="Cari">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.2-3.2"/></svg>
        </button>
    </form>

    <div class="bt-nav__end">
        @guest
            <a href="{{ route('login') }}" class="btn bt-btn bt-btn--sm" aria-label="Masuk ke akun">
                <span class="bt-btn__label">Login</span>
                <span class="bt-btn__disc" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M5 12h13M13 6l6 6-6 6"/></svg>
                </span>
            </a>
        @endguest

        @auth
            <details class="bt-user">
                <summary>
                    <span class="bt-user__avatar" aria-hidden="true">{{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</span>
                    <span>Halo, {{ \Illuminate\Support\Str::limit(Auth::user()->name, 14) }}</span>
                </summary>
                <div class="bt-user__menu">
                    <a href="{{ route('orders.index') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/><path d="M12 7v5l3 2"/></svg>
                        Riwayat Pembelian
                    </a>
                    @if (Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                            Dashboard Admin
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="is-danger">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 17v-2h4v-2h-4v-2l-5 3 5 3m9-12H5q-.825 0-1.413.588T3 7v10q0 .825.587 1.413T5 19h14q.825 0 1.413-.587T21 17v-3h-2v3H5V7h14v3h2V7q0-.825-.587-1.413T19 5z"/></svg>
                            Logout
                        </button>
                    </form>
                </div>
            </details>
        @endauth

        <button id="bt-menu-toggle" class="bt-round bt-nav__menu" type="button" aria-expanded="false" aria-controls="bt-mobile-menu" aria-label="Buka menu">
            <svg class="bt-ic-menu" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 8h16M4 16h16"/></svg>
            <svg class="bt-ic-close" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
    </div>
</header>

<div id="bt-mobile-menu" class="bt-mobile" aria-label="Menu navigasi">
    <a href="{{ route('home') }}" class="bt-mobile__link">Event <span aria-hidden="true">→</span></a>
    <a href="{{ route('home') }}#cara-pesan" class="bt-mobile__link">Cara Pesan <span aria-hidden="true">→</span></a>
    @auth
        <a href="{{ route('orders.index') }}" class="bt-mobile__link">Riwayat <span aria-hidden="true">→</span></a>
    @endauth

    <form class="bt-mobile__search" method="GET" action="{{ route('home') }}" role="search">
        @if (request()->filled('kategori'))
            <input type="hidden" name="kategori" value="{{ request('kategori') }}">
        @endif
        <label class="bt-sr-only" for="bt-mobile-search">Cari event</label>
        <input id="bt-mobile-search" type="search" name="search" value="{{ $searchTerm }}" placeholder="Cari event, lokasi...">
        <button type="submit" aria-label="Cari">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.2-3.2"/></svg>
        </button>
    </form>

    @guest
        <div class="bt-mobile__auth">
            <a href="{{ route('login') }}" class="btn bt-btn bt-btn--solo">Login</a>
            <a href="{{ route('register') }}" class="btn bt-btn bt-btn--solo bt-btn--ghost">Register</a>
        </div>
    @endguest

    @auth
        <div class="bt-mobile__user">
            <p>Masuk sebagai <strong>{{ Auth::user()->name }}</strong></p>
            @if (Auth::user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="btn bt-btn bt-btn--solo">Dashboard Admin</a>
            @endif
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn bt-btn bt-btn--solo bt-btn--ghost" style="width:100%">Logout</button>
            </form>
        </div>
    @endauth
</div>
