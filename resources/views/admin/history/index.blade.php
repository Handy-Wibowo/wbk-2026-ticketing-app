<x-layouts.admin title="History Pembelian">
    <div class="adm-page">
        <div class="adm-head">
            <div>
                <p class="bt-kicker">Transaksi</p>
                <h1 class="adm-title">History Pembelian</h1>
                <p class="adm-sub">Pantau seluruh transaksi pembelian tiket yang dilakukan user.</p>
            </div>
            <div class="adm-head__actions">
                <span class="adm-count-pill adm-count-pill--accent">{{ $histories->count() }} transaksi</span>
            </div>
        </div>

        <section class="card adm-panel" aria-label="Daftar transaksi">
            <div class="adm-panel__head">
                <div>
                    <h2 class="adm-panel__title">Daftar Transaksi</h2>
                    <p class="adm-panel__sub">Diurutkan dari transaksi terbaru</p>
                </div>
            </div>

            <div class="adm-table-wrap">
                <table class="table adm-table">
                    <thead>
                        <tr>
                            <th class="adm-table__num">No</th>
                            <th>Nama Pembeli</th>
                            <th>Event</th>
                            <th>Metode Pembayaran</th>
                            <th>Tanggal Pembelian</th>
                            <th>Total Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($histories as $index => $history)
                            <tr>
                                <td class="adm-table__num">{{ $index + 1 }}</td>
                                <td>
                                    <div class="adm-table__name">{{ $history->user->name }}</div>
                                    <div class="adm-table__muted">Order #{{ $history->id }}</div>
                                </td>
                                <td>{{ $history->event?->judul ?? '-' }}</td>
                                <td>
                                    <span class="adm-count-pill">{{ $history->tipePembayaran?->nama ?? '-' }}</span>
                                </td>
                                <td class="adm-table__muted">{{ $history->created_at->format('d M Y') }}</td>
                                <td class="adm-table__price">Rp {{ number_format($history->total_harga, 0, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('admin.histories.show', $history->id) }}" class="btn adm-btn adm-btn--ghost adm-btn--sm">
                                        <x-user.icon name="eye" />
                                        <span>Detail</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="adm-table__empty">Tidak ada history pembelian tersedia.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-layouts.admin>
