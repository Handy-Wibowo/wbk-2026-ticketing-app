<x-layouts.admin title="Manajemen Event">
    <div class="adm-page">
        <div class="adm-head">
            <div>
                <p class="bt-kicker">Katalog</p>
                <h1 class="adm-title">Manajemen Event</h1>
                <p class="adm-sub">Kelola event yang tampil di homepage — tambah, edit, lihat detail, dan atur tiketnya.</p>
            </div>
            <div class="adm-head__actions">
                <a href="{{ route('admin.events.create') }}" class="btn adm-btn adm-btn--accent">
                    <x-user.icon name="plus" />
                    <span>Tambah Event</span>
                </a>
            </div>
        </div>

        <section class="card adm-panel" aria-label="Daftar event">
            <div class="adm-panel__head">
                <div>
                    <h2 class="adm-panel__title">Daftar Event</h2>
                    <p class="adm-panel__sub">{{ $events->count() }} event terdaftar</p>
                </div>
                <span class="adm-count-pill">{{ $events->count() }} total</span>
            </div>

            <div class="adm-table-wrap">
                <table class="table adm-table">
                    <thead>
                        <tr>
                            <th class="adm-table__num">No</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                            <th>Lokasi</th>
                            <th style="width: 230px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($events as $index => $event)
                            <tr>
                                <td class="adm-table__num">{{ $index + 1 }}</td>
                                <td>
                                    <div class="adm-table__title">
                                        <span class="adm-table__thumb">
                                            <img src="{{ $event->imageUrl() }}" alt="{{ $event->judul }}" loading="lazy">
                                        </span>
                                        <div>
                                            <div class="adm-table__name">{{ $event->judul }}</div>
                                            <div class="adm-table__muted">{{ $event->tikets->count() }} tiket</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="adm-count-pill">{{ $event->kategori->nama }}</span></td>
                                <td class="adm-table__muted">{{ $event->tanggal_waktu->format('d M Y') }}</td>
                                <td class="adm-table__muted">{{ $event->lokasi }}</td>
                                <td>
                                    <div class="adm-table__actions">
                                        <a href="{{ route('admin.events.show', $event->id) }}" class="btn adm-btn adm-btn--ghost adm-btn--sm">
                                            <x-user.icon name="eye" />
                                            <span>Detail</span>
                                        </a>
                                        <a href="{{ route('admin.events.edit', $event->id) }}" class="btn adm-btn adm-btn--accent adm-btn--sm">
                                            <x-user.icon name="edit" />
                                            <span>Edit</span>
                                        </a>
                                        <button class="btn adm-btn adm-btn--danger adm-btn--sm" type="button"
                                            onclick="openDeleteModal(this)" data-id="{{ $event->id }}">
                                            <x-user.icon name="trash" />
                                            <span>Hapus</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="adm-table__empty">Tidak ada event tersedia.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Delete Modal -->
    <dialog id="delete_modal" class="modal bt-modal">
        <form method="POST" class="modal-box bt-modal__box">
            @csrf
            @method('DELETE')

            <input type="hidden" name="event_id" id="delete_event_id">

            <h3 class="bt-modal__title">Hapus Event</h3>
            <p class="bt-modal__text">Apakah Anda yakin ingin menghapus event ini? Tiket dan transaksi terkait juga akan terhapus.</p>
            <div class="modal-action bt-modal__actions">
                <button class="btn bt-btn bt-btn--ghost bt-btn--sm bt-btn--solo" type="button" onclick="delete_modal.close()">Batal</button>
                <button class="btn adm-btn adm-btn--danger" type="submit">Hapus</button>
            </div>
        </form>
    </dialog>

    @push('scripts')
        <script>
            function openDeleteModal(button) {
                const id = button.dataset.id;
                const form = document.querySelector('#delete_modal form');
                document.getElementById("delete_event_id").value = id;

                // Set action dengan parameter ID
                form.action = `/admin/events/${id}`;

                delete_modal.showModal();
            }
        </script>
    @endpush
</x-layouts.admin>
