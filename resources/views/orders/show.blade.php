<x-layouts.app :title="'Order #' . $order->id . ' — BengTix'">
    <section class="bt-page">
        <div class="bt-container">
            <nav class="bt-crumbs" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('orders.index') }}">Riwayat Pembelian</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Order #{{ $order->id }}</span>
            </nav>

            <div class="bt-page__head">
                <div>
                    <p class="bt-kicker">Detail Pemesanan</p>
                    <h1 class="bt-page__title">Order #{{ $order->id }}</h1>
                    <p class="bt-page__sub">
                        {{ $order->order_date->locale('id')->translatedFormat('d F Y, H:i') }}
                        @if ($order->event)
                            · {{ $order->event->judul }}
                        @endif
                    </p>
                </div>
            </div>

            <div class="bt-order-layout">
                <div class="card bt-panel" data-reveal>
                    <div class="bt-order-event__media">
                        <img src="{{ $order->event?->imageUrl() ?? asset('images/konser.jpeg') }}"
                            alt="{{ $order->event?->judul ?? 'Event' }}">
                    </div>

                    <div class="bt-panel__body">
                        <div class="bt-event-hero__tags">
                            @if ($order->event?->kategori)
                                <span class="bt-badge bt-badge--accent">{{ $order->event->kategori->nama }}</span>
                            @endif
                            <span class="bt-badge">Order #{{ $order->id }}</span>
                        </div>

                        <h2 class="bt-order-event__title">{{ $order->event?->judul ?? 'Event' }}</h2>

                        <p class="bt-order-event__meta">
                            {{ $order->event?->lokasi ?? '' }}
                            @if ($order->event?->tanggal_waktu)
                                · {{ \Carbon\Carbon::parse($order->event->tanggal_waktu)->locale('id')->translatedFormat('d F Y, H:i') }}
                            @endif
                        </p>
                    </div>
                </div>

                <aside class="bt-summary" data-reveal style="--i: 1">
                    <h2 class="bt-summary__title">Rincian Pesanan</h2>

                    <div class="bt-order-items">
                        @foreach ($order->detailOrders as $d)
                            <div class="bt-order-item">
                                <div>
                                    <div class="bt-order-item__type">{{ $d->tiket->tipe }}</div>
                                    <div class="bt-order-item__qty">Qty: {{ $d->jumlah }}</div>
                                </div>
                                <div class="bt-order-item__price">
                                    Rp {{ number_format($d->subtotal_harga, 0, ',', '.') }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="bt-summary__divider"></div>

                    <div class="bt-summary__row">
                        <span>Metode Pembayaran</span>
                        <span class="bt-summary__value">{{ $order->tipePembayaran?->nama ?? '-' }}</span>
                    </div>

                    <div class="bt-summary__divider"></div>

                    <div class="bt-summary__row">
                        <span>Total</span>
                        <strong>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</strong>
                    </div>

                    <div class="bt-summary__divider"></div>

                    <a href="{{ route('orders.index') }}" class="btn bt-btn bt-btn--block">
                        <span class="bt-btn__label">Kembali ke Riwayat Pembelian</span>
                        <span class="bt-btn__disc" aria-hidden="true"><x-user.icon name="arrow" /></span>
                    </a>
                </aside>
            </div>
        </div>
    </section>
</x-layouts.app>
