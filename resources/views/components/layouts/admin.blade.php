<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Admin Dashboard' }} — BengTix Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Golos+Text:wght@400;500;600&family=National+Park:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/daisy.css', 'resources/css/site.css', 'resources/css/admin.css', 'resources/js/admin.js'])
</head>

<body class="bt-body adm">
    <input type="checkbox" id="adm-drawer" class="drawer-toggle adm-toggle" aria-hidden="true">

    <div class="drawer adm-shell">
        @include('components.admin.sidebar')

        <label for="adm-drawer" class="drawer-overlay adm-overlay" aria-label="Tutup menu"></label>

        <div class="drawer-content adm-main">
            <header class="navbar adm-topbar">
                <label for="adm-drawer" class="bt-round adm-burger" aria-label="Buka menu admin">
                    <x-user.icon name="menu" />
                </label>

                <div class="adm-topbar__title">
                    <span class="adm-topbar__kicker">Admin</span>
                    <span class="adm-topbar__name">{{ $title ?? 'Dashboard Admin' }}</span>
                </div>

                <div class="adm-topbar__right">
                    <a href="{{ route('home') }}" class="adm-topbar__link" title="Lihat situs pembeli">
                        <x-user.icon name="external" />
                        <span>Lihat Situs</span>
                    </a>
                </div>
            </header>

            <main class="adm-content">
                {{ $slot }}
            </main>

            <footer class="adm-footer">
                © {{ date('Y') }} BengTix Admin — simulasi pemesanan tiket event.
            </footer>
        </div>
    </div>

    @if (session('success'))
        <div class="bt-toast" data-toast role="status">
            <x-user.icon name="check" />
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="bt-toast bt-toast--error" data-toast role="alert">
            <x-user.icon name="close" />
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="bt-toast bt-toast--error" data-toast role="alert">
            <x-user.icon name="close" />
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @stack('scripts')
</body>

</html>
