<x-layouts.admin title="Detail Pemesanan">
    <div class="adm-page">
        <div class="adm-head">
            <div>
                <p class="bt-kicker">Transaksi / Detail</p>
                <h1 class="adm-title">Detail Pemesanan</h1>
                <p class="adm-sub">Order #{{ $order->id }} • {{ $order->order_date->format('d M Y H:i') }}</p>
            </div>
            <div class="adm-head__actions">
                <a href="{{ route('admin.histories.index') }}" class="btn adm-btn adm-btn--ghost">
                    <x-user.icon name="left" />
                    <span>Kembali ke Riwayat</span>
                </a>
            </div>
        </div>

        <div class="adm-order-grid">
            <section class="card adm-order-card" aria-label="Info event">
                <div class="adm-order-card__media">
                    <img src="{{ $order->event?->imageUrl() ?? asset('images/konser.jpeg') }}"
                        alt="{{ $order->event?->judul ?? 'Event' }}">
                </div>
                <div class="adm-order-card__body">
                    <div class="adm-event-hero__tags">
                        @if ($order->event?->kategori)
                            <span class="adm-count-pill adm-count-pill--accent">{{ $order->event->kategori->nama }}</span>
                        @endif
                        <span class="adm-count-pill">Order #{{ $order->id }}</span>
                    </div>
                    <h2 class="adm-order-card__title">{{ $order->event?->judul ?? 'Event' }}</h2>
                    <p class="adm-order-card__meta">
                        {{ $order->event?->lokasi ?? '' }}
                        @if ($order->event?->tanggal_waktu)
                            · {{ $order->event->tanggal_waktu->format('d M Y, H:i') }}
                        @endif
                    </p>
                    <p class="adm-order-card__meta">Pembeli: <strong>{{ $order->user?->name ?? '-' }}</strong></p>
                </div>
            </section>

            <aside class="bt-summary" style="position: static">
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

                <a href="{{ route('admin.histories.index') }}" class="btn bt-btn bt-btn--block">
                    <span class="bt-btn__label">Kembali ke Riwayat</span>
                    <span class="bt-btn__disc" aria-hidden="true"><x-user.icon name="arrow" /></span>
                </a>
            </aside>
        </div>
    </div>
</x-layouts.admin>
