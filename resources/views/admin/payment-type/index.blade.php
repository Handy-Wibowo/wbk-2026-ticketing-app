<x-layouts.admin title="Manajemen Tipe Pembayaran">
    <div class="adm-page">
        <div class="adm-head">
            <div>
                <p class="bt-kicker">Pembayaran</p>
                <h1 class="adm-title">Manajemen Tipe Pembayaran</h1>
                <p class="adm-sub">Kelola metode pembayaran yang tersedia di sistem — transfer bank, e-wallet, cash, dan lainnya.</p>
            </div>
            <div class="adm-head__actions">
                <button class="btn adm-btn adm-btn--accent" type="button" onclick="add_modal.showModal()">
                    <x-user.icon name="plus" />
                    <span>Tambah Tipe Pembayaran</span>
                </button>
            </div>
        </div>

        <section class="card adm-panel" aria-label="Daftar tipe pembayaran">
            <div class="adm-panel__head">
                <div>
                    <h2 class="adm-panel__title">Daftar Tipe Pembayaran</h2>
                    <p class="adm-panel__sub">{{ $paymentTypes->count() }} tipe pembayaran terdaftar</p>
                </div>
                <span class="adm-count-pill">{{ $paymentTypes->count() }} total</span>
            </div>

            <div class="adm-table-wrap">
                <table class="table adm-table">
                    <thead>
                        <tr>
                            <th class="adm-table__num">No</th>
                            <th>Nama Tipe Pembayaran</th>
                            <th style="width: 220px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($paymentTypes as $index => $paymentType)
                            <tr>
                                <td class="adm-table__num">{{ $index + 1 }}</td>
                                <td>
                                    <div class="adm-table__name">{{ $paymentType->nama }}</div>
                                </td>
                                <td>
                                    <div class="adm-table__actions">
                                        <button class="btn adm-btn adm-btn--ghost adm-btn--sm" type="button"
                                            onclick="openEditModal(this)" data-id="{{ $paymentType->id }}"
                                            data-nama="{{ $paymentType->nama }}">
                                            <x-user.icon name="edit" />
                                            <span>Edit</span>
                                        </button>
                                        <button class="btn adm-btn adm-btn--danger adm-btn--sm" type="button"
                                            onclick="openDeleteModal(this)" data-id="{{ $paymentType->id }}"
                                            data-nama="{{ $paymentType->nama }}">
                                            <x-user.icon name="trash" />
                                            <span>Hapus</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="adm-table__empty">Tidak ada tipe pembayaran tersedia.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Add Payment Type Modal -->
    <dialog id="add_modal" class="modal bt-modal">
        <form method="POST" action="{{ route('admin.payment-types.store') }}" class="modal-box bt-modal__box" data-once>
            @csrf
            <h3 class="bt-modal__title">Tambah Tipe Pembayaran</h3>
            <div class="bt-field">
                <label class="bt-label" for="add_payment_type_name">Nama Tipe Pembayaran</label>
                <input id="add_payment_type_name" type="text" placeholder="Contoh: Transfer Bank, E-Wallet, Cash" class="bt-input" name="nama" maxlength="255" required />
            </div>
            <div class="modal-action bt-modal__actions">
                <button class="btn bt-btn bt-btn--ghost bt-btn--sm bt-btn--solo" type="button" onclick="add_modal.close()">Batal</button>
                <button class="btn bt-btn bt-btn--accent bt-btn--sm bt-btn--solo" type="submit">Simpan</button>
            </div>
        </form>
    </dialog>

    <!-- Edit Payment Type Modal -->
    <dialog id="edit_modal" class="modal bt-modal">
        <form method="POST" class="modal-box bt-modal__box" data-once>
            @csrf
            @method('PUT')

            <input type="hidden" name="payment_type_id" id="edit_payment_type_id">

            <h3 class="bt-modal__title">Edit Tipe Pembayaran</h3>
            <div class="bt-field">
                <label class="bt-label" for="edit_payment_type_name">Nama Tipe Pembayaran</label>
                <input type="text" placeholder="Masukkan nama tipe pembayaran" class="bt-input"
                    id="edit_payment_type_name" name="nama" maxlength="255" required />
            </div>
            <div class="modal-action bt-modal__actions">
                <button class="btn bt-btn bt-btn--ghost bt-btn--sm bt-btn--solo" type="button" onclick="edit_modal.close()">Batal</button>
                <button class="btn bt-btn bt-btn--accent bt-btn--sm bt-btn--solo" type="submit">Simpan</button>
            </div>
        </form>
    </dialog>

    <!-- Delete Modal -->
    <dialog id="delete_modal" class="modal bt-modal">
        <form method="POST" class="modal-box bt-modal__box" data-once>
            @csrf
            @method('DELETE')

            <input type="hidden" name="payment_type_id" id="delete_payment_type_id">

            <h3 class="bt-modal__title">Hapus Tipe Pembayaran</h3>
            <p class="bt-modal__text">Apakah Anda yakin ingin menghapus tipe pembayaran <strong id="delete_payment_type_name"></strong>?</p>
            <div class="modal-action bt-modal__actions">
                <button class="btn bt-btn bt-btn--ghost bt-btn--sm bt-btn--solo" type="button" onclick="delete_modal.close()">Batal</button>
                <button class="btn adm-btn adm-btn--danger" type="submit">Hapus</button>
            </div>
        </form>
    </dialog>

    @push('scripts')
        <script>
            function openEditModal(button) {
                const id = button.dataset.id;
                const form = document.querySelector('#edit_modal form');

                document.getElementById("edit_payment_type_name").value = button.dataset.nama;
                document.getElementById("edit_payment_type_id").value = id;

                form.action = `/admin/payment-types/${id}`;

                edit_modal.showModal();
            }

            function openDeleteModal(button) {
                const id = button.dataset.id;
                const form = document.querySelector('#delete_modal form');

                document.getElementById("delete_payment_type_id").value = id;
                document.getElementById("delete_payment_type_name").textContent = button.dataset.nama ?? '';

                form.action = `/admin/payment-types/${id}`;

                delete_modal.showModal();
            }
        </script>
    @endpush
</x-layouts.admin>
