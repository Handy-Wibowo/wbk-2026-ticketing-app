<aside id="adm-sidebar" class="drawer-side adm-sidebar" aria-label="Navigasi admin">
    <a href="{{ route('admin.dashboard') }}" class="adm-sidebar__logo" aria-label="BengTix Admin">
        <img src="{{ asset('assets/images/logo_bengkod.svg') }}" alt="BengTix">
    </a>

    <nav class="menu adm-nav" aria-label="Menu utama admin">
        <span class="adm-nav__label">Menu</span>

        <a href="{{ route('admin.dashboard') }}" class="adm-nav__link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}"
            @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>
            <x-user.icon name="grid" />
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.categories.index') }}" class="adm-nav__link {{ request()->routeIs('admin.categories.*') ? 'is-active' : '' }}"
            @if (request()->routeIs('admin.categories.*')) aria-current="page" @endif>
            <x-user.icon name="tag" />
            <span>Manajemen Kategori</span>
        </a>

        <a href="{{ route('admin.events.index') }}" class="adm-nav__link {{ request()->routeIs('admin.events.*') ? 'is-active' : '' }}"
            @if (request()->routeIs('admin.events.*')) aria-current="page" @endif>
            <x-user.icon name="calendar" />
            <span>Manajemen Event</span>
        </a>

        <a href="{{ route('admin.payment-types.index') }}" class="adm-nav__link {{ request()->routeIs('admin.payment-types.*') ? 'is-active' : '' }}"
            @if (request()->routeIs('admin.payment-types.*')) aria-current="page" @endif>
            <x-user.icon name="receipt" />
            <span>Manajemen Tipe Pembayaran</span>
        </a>

        <a href="{{ route('admin.histories.index') }}" class="adm-nav__link {{ request()->routeIs('admin.histories.*') ? 'is-active' : '' }}"
            @if (request()->routeIs('admin.histories.*')) aria-current="page" @endif>
            <x-user.icon name="history" />
            <span>History Pembelian</span>
        </a>
    </nav>

    <div class="adm-sidebar__foot">
        @auth
            <div class="adm-userchip">
                <span class="adm-userchip__avatar" aria-hidden="true">{{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</span>
                <div class="adm-userchip__meta">
                    <div class="adm-userchip__name">{{ Auth::user()->name }}</div>
                    <div class="adm-userchip__role">Administrator</div>
                </div>
            </div>
        @endauth

        <div class="adm-sidebar__actions">
            <a href="{{ route('home') }}" class="adm-sidebtn" title="Lihat situs pembeli">
                <x-user.icon name="external" />
                <span>Situs</span>
            </a>
            <form action="{{ route('logout') }}" method="POST" style="margin: 0">
                @csrf
                <button type="submit" class="adm-sidebtn adm-sidebtn--danger" style="width: 100%">
                    <x-user.icon name="logout" />
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </div>
</aside>
