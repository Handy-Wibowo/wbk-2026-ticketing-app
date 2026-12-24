<x-layouts.app title="Riwayat Pembelian — BengTix">
    <section class="bt-page">
        <div class="bt-container">
            <div class="bt-page__head">
                <div>
                    <p class="bt-kicker">Akun Saya</p>
                    <h1 class="bt-page__title">Riwayat Pembelian</h1>
                    <p class="bt-page__sub">Semua tiket yang pernah kamu pesan tercatat di sini.</p>
                </div>
                <a href="{{ route('home') }}#events" class="btn bt-btn bt-btn--sm">
                    <span class="bt-btn__label">Cari Event Lain</span>
                    <span class="bt-btn__disc" aria-hidden="true"><x-user.icon name="arrow" /></span>
                </a>
            </div>

            @if ($orders->isEmpty())
                <div class="bt-empty" data-reveal>
                    <span class="bt-empty__icon"><x-user.icon name="ticket" /></span>
                    <h3>Belum ada pesanan</h3>
                    <p>Anda belum memiliki pesanan. Pilih event favoritmu dan checkout tiket pertamamu.</p>
                    <a href="{{ route('home') }}#events" class="btn bt-btn">
                        <span class="bt-btn__label">Jelajahi Event</span>
                        <span class="bt-btn__disc" aria-hidden="true"><x-user.icon name="arrow" /></span>
                    </a>
                </div>
            @else
                <div class="bt-order-list">
                    @foreach ($orders as $order)
                        <article class="card bt-order-card" data-reveal style="--i: {{ $loop->index % 6 }}">
                            <div class="bt-order-card__media">
                                <img src="{{ $order->event?->imageUrl() ?? asset('images/konser.jpeg') }}"
                                    alt="{{ $order->event?->judul ?? 'Event' }}" loading="lazy">
                            </div>

                            <div class="bt-order-card__body">
                                <div>
                                    <h2 class="bt-order-card__id">Order #{{ $order->id }}</h2>
                                    <p class="bt-order-card__meta">
                                        {{ $order->order_date->locale('id')->translatedFormat('d F Y, H:i') }}
                                    </p>
                                    <p class="bt-order-card__event">{{ $order->event?->judul ?? 'Event' }}</p>
                                    <div class="bt-order-card__pay">
                                        <span class="bt-badge">
                                            <x-user.icon name="receipt" />
                                            {{ $order->tipePembayaran?->nama ?? 'Tipe pembayaran tidak tersedia' }}
                                        </span>
                                    </div>
                                </div>

                                <div class="bt-order-card__right">
                                    <span class="bt-order-card__total">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                                    <a href="{{ route('orders.show', $order) }}" class="btn bt-btn bt-btn--sm">
                                        <span class="bt-btn__label">Lihat Detail</span>
                                        <span class="bt-btn__disc" aria-hidden="true"><x-user.icon name="arrow" /></span>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>
