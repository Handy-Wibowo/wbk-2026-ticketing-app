<x-layouts.admin :title="'Detail Event — ' . $event->judul">
    <div class="adm-page">
        <div class="adm-head">
            <div>
                <p class="bt-kicker">Katalog / Event / Detail</p>
                <h1 class="adm-title">Detail Event</h1>
                <p class="adm-sub">Informasi event (read-only) beserta daftar tiket yang bisa dikelola.</p>
            </div>
            <div class="adm-head__actions">
                <a href="{{ route('admin.events.edit', $event->id) }}" class="btn adm-btn adm-btn--accent">
                    <x-user.icon name="edit" />
                    <span>Edit Event</span>
                </a>
                <a href="{{ route('admin.events.index') }}" class="btn adm-btn adm-btn--ghost">
                    <x-user.icon name="left" />
                    <span>Kembali</span>
                </a>
            </div>
        </div>

        <section class="adm-event-summary" aria-label="Detail event">
            <div class="adm-event-summary__media">
                <img src="{{ $event->imageUrl() }}" alt="{{ $event->judul }}">
            </div>

            <div class="adm-kv">
                <div class="adm-kv__item">
                    <div class="adm-kv__label">Judul Event</div>
                    <div class="adm-kv__value">{{ $event->judul }}</div>
                </div>
                <div class="adm-kv__item">
                    <div class="adm-kv__label">Kategori</div>
                    <div class="adm-kv__value">{{ $event->kategori?->nama ?? '-' }}</div>
                </div>
                <div class="adm-kv__item">
                    <div class="adm-kv__label">Tanggal &amp; Waktu</div>
                    <div class="adm-kv__value">{{ $event->tanggal_waktu->format('d M Y, H:i') }}</div>
                </div>
                <div class="adm-kv__item">
                    <div class="adm-kv__label">Lokasi</div>
                    <div class="adm-kv__value">{{ $event->lokasi }}</div>
                </div>
                <div class="adm-kv__item adm-kv__item--wide">
                    <div class="adm-kv__label">Deskripsi</div>
                    <div class="adm-kv__value adm-kv__value--prose">{{ $event->deskripsi }}</div>
                </div>
            </div>
        </section>

        <div class="adm-section-head">
            <div>
                <h2 class="adm-panel__title">List Ticket</h2>
                <p class="adm-panel__sub">Tiket reguler dan premium untuk event ini.</p>
            </div>
            <button onclick="add_ticket_modal.showModal()" class="btn adm-btn adm-btn--accent" type="button">
                <x-user.icon name="plus" />
                <span>Tambah Ticket</span>
            </button>
        </div>

        <section class="card adm-panel" aria-label="Daftar tiket">
            <div class="adm-table-wrap">
                <table class="table adm-table" style="min-width: 560px">
                    <thead>
                        <tr>
                            <th class="adm-table__num">No</th>
                            <th>Tipe</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th style="width: 210px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tickets as $index => $ticket)
                            <tr>
                                <td class="adm-table__num">{{ $index + 1 }}</td>
                                <td>
                                    <span class="adm-count-pill {{ $ticket->tipe === 'premium' ? 'adm-count-pill--accent' : '' }}">{{ ucfirst($ticket->tipe) }}</span>
                                </td>
                                <td class="adm-table__price">Rp {{ number_format($ticket->harga, 0, ',', '.') }}</td>
                                <td>{{ $ticket->stok }}</td>
                                <td>
                                    <div class="adm-table__actions">
                                        <button class="btn adm-btn adm-btn--ghost adm-btn--sm" type="button" onclick="openEditModal(this)"
                                            data-id="{{ $ticket->id }}" data-tipe="{{ $ticket->tipe }}"
                                            data-harga="{{ $ticket->harga }}"
                                            data-stok="{{ $ticket->stok }}">
                                            <x-user.icon name="edit" />
                                            <span>Edit</span>
                                        </button>
                                        <button class="btn adm-btn adm-btn--danger adm-btn--sm" type="button" onclick="openDeleteModal(this)"
                                            data-id="{{ $ticket->id }}">
                                            <x-user.icon name="trash" />
                                            <span>Hapus</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="adm-table__empty">Tidak ada ticket tersedia.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Add Ticket Modal -->
    <dialog id="add_ticket_modal" class="modal bt-modal">
        <form method="POST" action="{{ route('admin.tickets.store') }}" class="modal-box bt-modal__box">
            @csrf

            <h3 class="bt-modal__title">Tambah Ticket</h3>

            <input type="hidden" name="event_id" value="{{ $event->id }}">

            <div class="bt-field">
                <label class="bt-label" for="add_tipe">Tipe Ticket</label>
                <select id="add_tipe" name="tipe" class="bt-input bt-input--select" required>
                    <option value="" disabled selected>Pilih Tipe Ticket</option>
                    <option value="reguler">Regular</option>
                    <option value="premium">Premium</option>
                </select>
            </div>
            <div class="bt-field">
                <label class="bt-label" for="add_harga">Harga</label>
                <input id="add_harga" type="number" name="harga" placeholder="Contoh: 50000" class="bt-input" required />
            </div>
            <div class="bt-field">
                <label class="bt-label" for="add_stok">Stok</label>
                <input id="add_stok" type="number" name="stok" placeholder="Contoh: 100" class="bt-input" required />
            </div>
            <div class="modal-action bt-modal__actions">
                <button class="btn bt-btn bt-btn--ghost bt-btn--sm bt-btn--solo" type="button" onclick="add_ticket_modal.close()">Batal</button>
                <button class="btn bt-btn bt-btn--accent bt-btn--sm bt-btn--solo" type="submit">Tambah</button>
            </div>
        </form>
    </dialog>

    <!-- Edit Ticket Modal -->
    <dialog id="edit_ticket_modal" class="modal bt-modal">
        <form method="POST" class="modal-box bt-modal__box">
            @csrf
            @method('PUT')

            <input type="hidden" name="ticket_id" id="edit_ticket_id">

            <h3 class="bt-modal__title">Edit Ticket</h3>

            <div class="bt-field">
                <label class="bt-label" for="edit_tipe">Tipe Ticket</label>
                <select name="tipe" id="edit_tipe" class="bt-input bt-input--select" required>
                    <option value="" disabled>Pilih Tipe Ticket</option>
                    <option value="reguler">Regular</option>
                    <option value="premium">Premium</option>
                </select>
            </div>
            <div class="bt-field">
                <label class="bt-label" for="edit_harga">Harga</label>
                <input type="number" name="harga" id="edit_harga" placeholder="Contoh: 50000" class="bt-input" required />
            </div>
            <div class="bt-field">
                <label class="bt-label" for="edit_stok">Stok</label>
                <input type="number" name="stok" id="edit_stok" placeholder="Contoh: 100" class="bt-input" required />
            </div>
            <div class="modal-action bt-modal__actions">
                <button class="btn bt-btn bt-btn--ghost bt-btn--sm bt-btn--solo" type="button" onclick="edit_ticket_modal.close()">Batal</button>
                <button class="btn bt-btn bt-btn--accent bt-btn--sm bt-btn--solo" type="submit">Simpan</button>
            </div>
        </form>
    </dialog>

    <!-- Delete Ticket Modal -->
    <dialog id="delete_modal" class="modal bt-modal">
        <form method="POST" class="modal-box bt-modal__box">
            @csrf
            @method('DELETE')

            <input type="hidden" name="ticket_id" id="delete_ticket_id">

            <h3 class="bt-modal__title">Hapus Ticket</h3>
            <p class="bt-modal__text">Apakah Anda yakin ingin menghapus ticket ini?</p>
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
                document.getElementById("delete_ticket_id").value = id;

                // Set action dengan parameter ID
                form.action = `/admin/tickets/${id}`;
                delete_modal.showModal();
            }

            function openEditModal(button) {
                const id = button.dataset.id;
                const tipe = button.dataset.tipe;
                const harga = button.dataset.harga;
                const stok = button.dataset.stok;

                const form = document.querySelector('#edit_ticket_modal form');
                document.getElementById("edit_ticket_id").value = id;
                document.getElementById("edit_tipe").value = tipe;
                document.getElementById("edit_harga").value = harga;
                document.getElementById("edit_stok").value = stok;

                // Set action dengan parameter ID
                form.action = `/admin/tickets/${id}`;
                edit_ticket_modal.showModal();
            }
        </script>
    @endpush
</x-layouts.admin>
