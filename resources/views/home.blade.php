<x-layouts.app title="BengTix — Beli tiket, auto asik.">
    @php
        $featuredPrice = $featured?->tikets_min_harga
            ? 'Rp ' . number_format($featured->tikets_min_harga, 0, ',', '.')
            : 'Harga belum tersedia';

        $filterParams = array_filter([
            'kategori' => request('kategori'),
            'search' => request('search'),
            'sort' => request('sort'),
        ]);
    @endphp

    {{-- HERO / OPENING --}}
    <section class="bt-hero" aria-labelledby="hero-title">
        <div class="bt-container">
            <div class="bt-hero__grid">
                <div class="bt-hero__copy">
                    <p class="bt-eyebrow"><span class="bt-dot" aria-hidden="true"></span> Platform Tiket Event — BengTix</p>

                    <h1 id="hero-title" class="bt-hero__title">
                        <span class="bt-word"><span class="bt-word__in" style="--i: 0">Hi,</span></span>
                        <span class="bt-word"><span class="bt-word__in" style="--i: 1">Amankan</span></span>
                        <span class="bt-word"><span class="bt-word__in bt-word__in--accent" style="--i: 2">Tiketmu</span></span>
                        <span class="bt-word"><span class="bt-word__in" style="--i: 3">yuk.</span></span>
                    </h1>

                    <p class="bt-hero__lead">
                        <strong>BengTix: Beli tiket, auto asik.</strong> Pilih event favoritmu, tentukan jumlah tiket, lalu checkout — pesanan langsung tercatat di riwayat pembelian.
                    </p>

                    <div class="bt-hero__actions">
                        <a href="#events" class="btn bt-btn">
                            <span class="bt-btn__label">Jelajahi Event</span>
                            <span class="bt-btn__disc" aria-hidden="true"><x-user.icon name="arrow" /></span>
                        </a>
                        @auth
                            <a href="{{ route('orders.index') }}" class="btn bt-btn bt-btn--ghost">Riwayat Pembelian</a>
                        @else
                            <a href="{{ route('login') }}" class="btn bt-btn bt-btn--ghost">Masuk</a>
                        @endauth
                    </div>

                    <div class="bt-stats">
                        <div class="bt-stat">
                            <span class="bt-stat__num" data-countup="{{ $stats['events'] }}">{{ number_format($stats['events'], 0, ',', '.') }}</span>
                            <span class="bt-stat__label">Event tersedia</span>
                        </div>
                        <div class="bt-stat">
                            <span class="bt-stat__num" data-countup="{{ $stats['categories'] }}">{{ number_format($stats['categories'], 0, ',', '.') }}</span>
                            <span class="bt-stat__label">Kategori</span>
                        </div>
                        <div class="bt-stat">
                            <span class="bt-stat__num" data-countup="{{ $stats['tickets'] }}">{{ number_format($stats['tickets'], 0, ',', '.') }}</span>
                            <span class="bt-stat__label">Tiket tersedia</span>
                        </div>
                        <div class="bt-stat">
                            <span class="bt-stat__num" data-countup="{{ $stats['orders'] }}">{{ number_format($stats['orders'], 0, ',', '.') }}</span>
                            <span class="bt-stat__label">Transaksi</span>
                        </div>
                    </div>
                </div>

                <div class="bt-hero__stage">
                    <div class="bt-window">
                        <div class="bt-window__pan">
                            <img
                                src="{{ $featured?->imageUrl() ?? asset('images/konser.jpeg') }}"
                                alt="{{ $featured?->judul ?? 'Event BengTix' }}"
                                fetchpriority="high"
                            >
                        </div>
                        <div class="bt-window__shade"></div>

                        @if ($featured)
                            <span class="bt-badge bt-badge--dark bt-window__tag">{{ $featured->kategori?->nama ?? 'Event' }}</span>

                            <div class="bt-floatcard">
                                <p class="bt-floatcard__tag"><span class="bt-dot" aria-hidden="true"></span> Event terdekat</p>
                                <h2 class="bt-floatcard__title">{{ $featured->judul }}</h2>
                                <p class="bt-floatcard__meta">
                                    {{ $featured->tanggal_waktu->locale('id')->translatedFormat('d M Y, H:i') }} · {{ $featured->lokasi }}
                                </p>
                                <div class="bt-floatcard__foot">
                                    <span class="bt-floatcard__price">Mulai {{ $featuredPrice }}</span>
                                    <a href="{{ route('events.show', $featured) }}" class="bt-round bt-floatcard__go" aria-label="Lihat detail {{ $featured->judul }}">
                                        <x-user.icon name="arrow" />
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- EVENT CATALOG --}}
    <section id="events" class="bt-events" aria-labelledby="events-title">
        <div class="bt-container">
            <div class="bt-events__head" data-reveal>
                <p class="bt-kicker">Katalog Event</p>
                <h2 id="events-title" class="bt-events__title">Event</h2>
                <p class="bt-events__intro">Pilih konser, seminar, atau workshop favoritmu — tiket reguler dan premium tersedia sesuai stok.</p>
            </div>

            <div class="bt-toolbar">
                <div class="bt-pills" aria-label="Filter kategori">
                    <x-user.category-pill
                        :label="'Semua'"
                        :active="!request()->filled('kategori')"
                        :href="route('home', array_filter(['search' => request('search'), 'sort' => request('sort')])) . '#events'" />
                    @foreach ($categories as $kategori)
                        <x-user.category-pill
                            :label="$kategori->nama"
                            :active="(string) request('kategori') === (string) $kategori->id"
                            :href="route('home', array_filter(['kategori' => $kategori->id, 'search' => request('search'), 'sort' => request('sort')])) . '#events'" />
                    @endforeach
                </div>

                <div class="bt-toolbar__right">
                    <span class="bt-count">{{ $events->count() }} event</span>
                    <form method="GET" action="{{ route('home') }}#events">
                        @if (request()->filled('kategori'))
                            <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                        @endif
                        @if (request()->filled('search'))
                            <input type="hidden" name="search" value="{{ request('search') }}">
                        @endif
                        <label class="bt-sr-only" for="bt-sort">Urutkan event</label>
                        <select id="bt-sort" name="sort" class="bt-select" onchange="this.form.submit()">
                            <option value="terdekat" @selected(request('sort', 'terdekat') === 'terdekat')>Tanggal terdekat</option>
                            <option value="termurah" @selected(request('sort') === 'termurah')>Harga termurah</option>
                        </select>
                    </form>
                </div>
            </div>

            @if (request()->filled('search'))
                <div class="bt-searchnote">
                    <span>Hasil pencarian untuk <strong>“{{ request('search') }}”</strong> — {{ $events->count() }} event ditemukan.</span>
                    <a href="{{ route('home', array_filter(['kategori' => request('kategori'), 'sort' => request('sort')])) }}#events">Reset pencarian</a>
                </div>
            @endif

            @if ($events->isEmpty())
                <div class="bt-empty" data-reveal>
                    <span class="bt-empty__icon"><x-user.icon name="ticket" /></span>
                    <h3>Event tidak ditemukan</h3>
                    <p>Coba kata kunci lain, pilih kategori berbeda, atau lihat semua event yang tersedia.</p>
                    <a href="{{ route('home') }}#events" class="btn bt-btn">
                        <span class="bt-btn__label">Lihat Semua Event</span>
                        <span class="bt-btn__disc" aria-hidden="true"><x-user.icon name="arrow" /></span>
                    </a>
                </div>
            @else
                <div class="bt-events__grid">
                    @foreach ($events as $event)
                        <x-user.event-card
                            :title="$event->judul"
                            :date="$event->tanggal_waktu"
                            :location="$event->lokasi"
                            :price="$event->tikets_min_harga"
                            :image="$event->gambar"
                            :category="$event->kategori?->nama"
                            :upcoming="$event->isUpcoming()"
                            :href="route('events.show', $event)"
                            :i="$loop->index % 6"
                        />
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- HOW IT WORKS --}}
    <section id="cara-pesan" class="bt-how" aria-labelledby="how-title">
        <div class="bt-container">
            <div class="bt-how__head">
                <div data-reveal>
                    <p class="bt-kicker">Alur Pemesanan</p>
                    <h2 id="how-title" class="bt-how__title">Cara Pesan</h2>
                </div>
                <p class="bt-how__intro" data-reveal style="--i: 1">
                    Tiga langkah singkat dari memilih event sampai tiket tercatat di riwayat pembelian — tanpa pembayaran, stok otomatis berkurang.
                </p>
            </div>

            <ol>
                <li class="bt-step" data-reveal style="--i: 0">
                    <span class="bt-step__num">01</span>
                    <h3 class="bt-step__title">Pilih Event</h3>
                    <p class="bt-step__text">Telusuri katalog, filter berdasarkan kategori, atau cari lewat nama event dan lokasi.</p>
                </li>
                <li class="bt-step" data-reveal style="--i: 1">
                    <span class="bt-step__num">02</span>
                    <h3 class="bt-step__title">Tentukan Tiket</h3>
                    <p class="bt-step__text">Pilih tipe reguler atau premium, atur jumlahnya lewat stepper — subtotal dan ringkasan langsung terhitung.</p>
                </li>
                <li class="bt-step" data-reveal style="--i: 2">
                    <span class="bt-step__num">03</span>
                    <h3 class="bt-step__title">Checkout &amp; Riwayat</h3>
                    <p class="bt-step__text">Konfirmasi pesanan lewat modal checkout; order tersimpan, stok berkurang, dan detailnya bisa dilihat di riwayat pembelian.</p>
                </li>
            </ol>
        </div>
    </section>
</x-layouts.app>
