<x-layouts.admin title="Tambah Event Baru">
    <div class="adm-page">
        <div class="adm-head">
            <div>
                <p class="bt-kicker">Katalog / Event</p>
                <h1 class="adm-title">Tambah Event Baru</h1>
                <p class="adm-sub">Isi informasi event dan unggah gambar. Event akan langsung tampil di homepage pembeli.</p>
            </div>
            <div class="adm-head__actions">
                <a href="{{ route('admin.events.index') }}" class="btn adm-btn adm-btn--ghost">
                    <x-user.icon name="left" />
                    <span>Kembali</span>
                </a>
            </div>
        </div>

        <div class="card adm-form-card">
            <form id="eventForm" class="adm-form" method="post" action="{{ route('admin.events.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="adm-form-grid">
                    <!-- Nama Event -->
                    <div class="bt-field adm-field-full">
                        <label class="bt-label" for="judul">Judul Event</label>
                        <input id="judul" type="text" name="judul" value="{{ old('judul') }}"
                            placeholder="Contoh: Konser Musik Rock" class="bt-input @error('judul') is-invalid @enderror" required />
                        @error('judul') <p class="bt-error">{{ $message }}</p> @enderror
                    </div>

                    <!-- Deskripsi -->
                    <div class="bt-field adm-field-full">
                        <label class="bt-label" for="deskripsi">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" placeholder="Deskripsi lengkap tentang event..."
                            class="bt-input bt-input--textarea @error('deskripsi') is-invalid @enderror" required>{{ old('deskripsi') }}</textarea>
                        @error('deskripsi') <p class="bt-error">{{ $message }}</p> @enderror
                    </div>

                    <!-- Tanggal & Waktu -->
                    <div class="bt-field">
                        <label class="bt-label" for="tanggal_waktu">Tanggal &amp; Waktu</label>
                        <input id="tanggal_waktu" type="datetime-local" name="tanggal_waktu" value="{{ old('tanggal_waktu') }}"
                            class="bt-input @error('tanggal_waktu') is-invalid @enderror" required />
                        @error('tanggal_waktu') <p class="bt-error">{{ $message }}</p> @enderror
                    </div>

                    <!-- Lokasi -->
                    <div class="bt-field">
                        <label class="bt-label" for="lokasi">Lokasi</label>
                        <input id="lokasi" type="text" name="lokasi" value="{{ old('lokasi') }}"
                            placeholder="Contoh: Stadion Utama" class="bt-input @error('lokasi') is-invalid @enderror" required />
                        @error('lokasi') <p class="bt-error">{{ $message }}</p> @enderror
                    </div>

                    <!-- Kategori -->
                    <div class="bt-field">
                        <label class="bt-label" for="kategori_id">Kategori</label>
                        <select id="kategori_id" name="kategori_id" class="bt-input bt-input--select @error('kategori_id') is-invalid @enderror" required>
                            <option value="" disabled {{ old('kategori_id') ? '' : 'selected' }}>Pilih Kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('kategori_id') === (string) $category->id)>{{ $category->nama }}</option>
                            @endforeach
                        </select>
                        @error('kategori_id') <p class="bt-error">{{ $message }}</p> @enderror
                    </div>

                    <!-- Upload Gambar -->
                    <div class="bt-field">
                        <label class="bt-label" for="gambar">Gambar Event</label>
                        <input id="gambar" type="file" name="gambar" accept="image/*"
                            class="bt-input @error('gambar') is-invalid @enderror" required />
                        <span class="bt-field__hint">Format: JPG, PNG · max 2MB</span>
                        @error('gambar') <p class="bt-error">{{ $message }}</p> @enderror
                    </div>

                    <!-- Preview Gambar -->
                    <div class="adm-preview adm-field-full">
                        <span class="bt-label">Preview Gambar</span>
                        <div id="imagePreview" class="adm-preview__frame is-hidden">
                            <img id="previewImg" src="" alt="Preview">
                        </div>
                        <span class="bt-field__hint" id="previewEmpty">Belum ada gambar dipilih.</span>
                    </div>
                </div>

                <!-- Tombol Submit -->
                <div class="adm-form-actions">
                    <button type="reset" class="btn bt-btn bt-btn--ghost bt-btn--sm bt-btn--solo">Reset</button>
                    <button type="submit" class="btn bt-btn bt-btn--accent bt-btn--sm bt-btn--solo">
                        <span class="bt-btn__label">Simpan Event</span>
                        <span class="bt-btn__disc" aria-hidden="true"><x-user.icon name="arrow" /></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            const form = document.getElementById('eventForm');
            const fileInput = form.querySelector('input[type="file"]');
            const imagePreview = document.getElementById('imagePreview');
            const previewImg = document.getElementById('previewImg');
            const previewEmpty = document.getElementById('previewEmpty');

            // Preview gambar saat dipilih
            fileInput.addEventListener('change', function (e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        previewImg.src = e.target.result;
                        imagePreview.classList.remove('is-hidden');
                        previewEmpty.style.display = 'none';
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Handle reset
            form.addEventListener('reset', function () {
                imagePreview.classList.add('is-hidden');
                previewEmpty.style.display = '';
                previewImg.src = '';
            });
        </script>
    @endpush
</x-layouts.admin>
