<x-layouts.admin title="Dashboard Admin">
    <div class="adm-page">
        <div class="adm-head">
            <div>
                <p class="bt-kicker"><span class="bt-dot" aria-hidden="true"></span> Ringkasan</p>
                <h1 class="adm-title">Dashboard Admin</h1>
                <p class="adm-sub">Ringkasan data utama BengTix — event, kategori, tiket, dan transaksi.</p>
            </div>
            <div class="adm-head__actions">
                <a href="{{ route('admin.events.create') }}" class="btn adm-btn adm-btn--accent">
                    <x-user.icon name="plus" />
                    <span>Tambah Event</span>
                </a>
                <a href="{{ route('admin.histories.index') }}" class="btn adm-btn adm-btn--ghost">
                    <x-user.icon name="history" />
                    <span>History</span>
                </a>
            </div>
        </div>

        <div class="adm-stats">
            <article class="card adm-stat adm-stat--dark">
                <div class="adm-stat__top">
                    <span class="adm-stat__label">Total Event</span>
                    <span class="adm-stat__icon"><x-user.icon name="calendar" /></span>
                </div>
                <div>
                    <p class="adm-stat__num">{{ $totalEvents ?? 0 }}</p>
                    <p class="adm-stat__hint" style="margin-top: 8px">Event terdaftar di katalog</p>
                </div>
            </article>

            <article class="card adm-stat adm-stat--accent">
                <div class="adm-stat__top">
                    <span class="adm-stat__label">Kategori</span>
                    <span class="adm-stat__icon"><x-user.icon name="tag" /></span>
                </div>
                <div>
                    <p class="adm-stat__num">{{ $totalCategories ?? 0 }}</p>
                    <p class="adm-stat__hint" style="margin-top: 8px">Kategori event aktif</p>
                </div>
            </article>

            <article class="card adm-stat">
                <div class="adm-stat__top">
                    <span class="adm-stat__label">Total Transaksi</span>
                    <span class="adm-stat__icon"><x-user.icon name="receipt" /></span>
                </div>
                <div>
                    <p class="adm-stat__num">{{ $totalOrders ?? 0 }}</p>
                    <p class="adm-stat__hint" style="margin-top: 8px">{{ number_format($totalTickets ?? 0, 0, ',', '.') }} tiket tersisa</p>
                </div>
            </article>
        </div>

        <section class="card adm-panel" aria-labelledby="recent-title">
            <div class="adm-panel__head">
                <div>
                    <h2 id="recent-title" class="adm-panel__title">Transaksi Terbaru</h2>
                    <p class="adm-panel__sub">5 order terakhir yang masuk</p>
                </div>
                <a href="{{ route('admin.histories.index') }}" class="btn adm-btn adm-btn--ghost adm-btn--sm">
                    <span>Lihat Semua</span>
                    <x-user.icon name="arrow" />
                </a>
            </div>

            <div class="adm-table-wrap">
                <table class="table adm-table">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Pembeli</th>
                            <th>Event</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentOrders ?? [] as $order)
                            <tr>
                                <td><span class="adm-count-pill">#{{ $order->id }}</span></td>
                                <td>{{ $order->user?->name ?? '-' }}</td>
                                <td>{{ $order->event?->judul ?? '-' }}</td>
                                <td class="adm-table__muted">{{ $order->created_at->locale('id')->translatedFormat('d M Y') }}</td>
                                <td class="adm-table__price">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('admin.histories.show', $order->id) }}" class="btn adm-btn adm-btn--ghost adm-btn--sm">
                                        <x-user.icon name="eye" />
                                        <span>Detail</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="adm-table__empty">Belum ada transaksi tersedia.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-layouts.admin>
