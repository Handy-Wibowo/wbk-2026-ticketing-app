<x-layouts.admin title="Manajemen Kategori">
    <div class="adm-page">
        <div class="adm-head">
            <div>
                <p class="bt-kicker">Katalog</p>
                <h1 class="adm-title">Manajemen Kategori</h1>
                <p class="adm-sub">Kelola kategori event yang tampil sebagai filter di homepage pembeli.</p>
            </div>
            <div class="adm-head__actions">
                <button class="btn adm-btn adm-btn--accent" type="button" onclick="add_modal.showModal()">
                    <x-user.icon name="plus" />
                    <span>Tambah Kategori</span>
                </button>
            </div>
        </div>

        <section class="card adm-panel" aria-label="Daftar kategori">
            <div class="adm-panel__head">
                <div>
                    <h2 class="adm-panel__title">Daftar Kategori</h2>
                    <p class="adm-panel__sub">{{ $categories->count() }} kategori terdaftar</p>
                </div>
                <span class="adm-count-pill">{{ $categories->count() }} total</span>
            </div>

            <div class="adm-table-wrap">
                <table class="table adm-table">
                    <thead>
                        <tr>
                            <th class="adm-table__num">No</th>
                            <th>Nama Kategori</th>
                            <th style="width: 220px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $index => $category)
                            <tr>
                                <td class="adm-table__num">{{ $index + 1 }}</td>
                                <td>
                                    <div class="adm-table__name">{{ $category->nama }}</div>
                                </td>
                                <td>
                                    <div class="adm-table__actions">
                                        <button class="btn adm-btn adm-btn--ghost adm-btn--sm" type="button"
                                            onclick="openEditModal(this)" data-id="{{ $category->id }}"
                                            data-nama="{{ $category->nama }}">
                                            <x-user.icon name="edit" />
                                            <span>Edit</span>
                                        </button>
                                        <button class="btn adm-btn adm-btn--danger adm-btn--sm" type="button"
                                            onclick="openDeleteModal(this)" data-id="{{ $category->id }}">
                                            <x-user.icon name="trash" />
                                            <span>Hapus</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="adm-table__empty">Tidak ada kategori tersedia.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Add Category Modal -->
    <dialog id="add_modal" class="modal bt-modal">
        <form method="POST" action="{{ route('admin.categories.store') }}" class="modal-box bt-modal__box">
            @csrf
            <h3 class="bt-modal__title">Tambah Kategori</h3>
            <div class="bt-field">
                <label class="bt-label" for="add_category_name">Nama Kategori</label>
                <input id="add_category_name" type="text" placeholder="Masukkan nama kategori" class="bt-input" name="nama" required />
            </div>
            <div class="modal-action bt-modal__actions">
                <button class="btn bt-btn bt-btn--ghost bt-btn--sm bt-btn--solo" type="button" onclick="add_modal.close()">Batal</button>
                <button class="btn bt-btn bt-btn--accent bt-btn--sm bt-btn--solo" type="submit">Simpan</button>
            </div>
        </form>
    </dialog>

    <!-- Edit Category Modal With Retrieve ID -->
    <dialog id="edit_modal" class="modal bt-modal">
        <form method="POST" class="modal-box bt-modal__box">
            @csrf
            @method('PUT')

            <input type="hidden" name="category_id" id="edit_category_id">

            <h3 class="bt-modal__title">Edit Kategori</h3>
            <div class="bt-field">
                <label class="bt-label" for="edit_category_name">Nama Kategori</label>
                <input type="text" placeholder="Masukkan nama kategori" class="bt-input" value="Kategori Contoh"
                    id="edit_category_name" name="nama" required />
            </div>
            <div class="modal-action bt-modal__actions">
                <button class="btn bt-btn bt-btn--ghost bt-btn--sm bt-btn--solo" type="button" onclick="edit_modal.close()">Batal</button>
                <button class="btn bt-btn bt-btn--accent bt-btn--sm bt-btn--solo" type="submit">Simpan</button>
            </div>
        </form>
    </dialog>

    <!-- Delete Modal -->
    <dialog id="delete_modal" class="modal bt-modal">
        <form method="POST" class="modal-box bt-modal__box">
            @csrf
            @method('DELETE')

            <input type="hidden" name="category_id" id="delete_category_id">

            <h3 class="bt-modal__title">Hapus Kategori</h3>
            <p class="bt-modal__text">Apakah Anda yakin ingin menghapus kategori ini? Event yang terkait juga akan terhapus.</p>
            <div class="modal-action bt-modal__actions">
                <button class="btn bt-btn bt-btn--ghost bt-btn--sm bt-btn--solo" type="button" onclick="delete_modal.close()">Batal</button>
                <button class="btn adm-btn adm-btn--danger" type="submit">Hapus</button>
            </div>
        </form>
    </dialog>

    @push('scripts')
        <script>
            function openEditModal(button) {
                const name = button.dataset.nama;
                const id = button.dataset.id;
                const form = document.querySelector('#edit_modal form');

                document.getElementById("edit_category_name").value = name;
                document.getElementById("edit_category_id").value = id;

                // Set action dengan parameter ID
                form.action = `/admin/categories/${id}`;

                edit_modal.showModal();
            }

            function openDeleteModal(button) {
                const id = button.dataset.id;
                const form = document.querySelector('#delete_modal form');
                document.getElementById("delete_category_id").value = id;

                // Set action dengan parameter ID
                form.action = `/admin/categories/${id}`;

                delete_modal.showModal();
            }
        </script>
    @endpush
</x-layouts.admin>
