<x-guest-layout title="Konfirmasi Password" kicker="Area Aman" heading="Konfirmasi password" sub="Ini area aman aplikasi. Konfirmasi passwordmu sebelum melanjutkan.">
    <form method="POST" action="{{ route('password.confirm') }}" class="bt-form" novalidate>
        @csrf

        <div class="bt-field">
            <label for="password" class="bt-label">Password</label>
            <div class="bt-password">
                <input id="password" type="password" name="password" required autocomplete="current-password"
                    class="bt-input @error('password') is-invalid @enderror" placeholder="Masukkan password">
                <button type="button" class="bt-password__toggle" data-password-toggle="password" aria-label="Tampilkan password">Lihat</button>
            </div>
            @error('password')
                <p class="bt-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="bt-form__actions">
            <button type="submit" class="btn bt-btn bt-btn--accent bt-btn--block">
                <span class="bt-btn__label">Konfirmasi</span>
                <span class="bt-btn__disc" aria-hidden="true"><x-user.icon name="arrow" /></span>
            </button>
        </div>
    </form>
</x-guest-layout>
