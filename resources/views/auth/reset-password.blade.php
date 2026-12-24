<x-guest-layout title="Reset Password" kicker="Pemulihan Akun" heading="Buat password baru" sub="Masukkan password baru untuk akunmu.">
    <form method="POST" action="{{ route('password.store') }}" class="bt-form" novalidate>
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div class="bt-field">
            <label for="email" class="bt-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username"
                class="bt-input @error('email') is-invalid @enderror" placeholder="nama@email.com">
            @error('email')
                <p class="bt-error">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="bt-field">
            <label for="password" class="bt-label">Password Baru</label>
            <div class="bt-password">
                <input id="password" type="password" name="password" required autocomplete="new-password"
                    class="bt-input @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter">
                <button type="button" class="bt-password__toggle" data-password-toggle="password" aria-label="Tampilkan password">Lihat</button>
            </div>
            @error('password')
                <p class="bt-error">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="bt-field">
            <label for="password_confirmation" class="bt-label">Konfirmasi Password</label>
            <div class="bt-password">
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                    class="bt-input @error('password_confirmation') is-invalid @enderror" placeholder="Ulangi password baru">
                <button type="button" class="bt-password__toggle" data-password-toggle="password_confirmation" aria-label="Tampilkan password">Lihat</button>
            </div>
            @error('password_confirmation')
                <p class="bt-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="bt-form__actions">
            <button type="submit" class="btn bt-btn bt-btn--accent bt-btn--block">
                <span class="bt-btn__label">Reset Password</span>
                <span class="bt-btn__disc" aria-hidden="true"><x-user.icon name="arrow" /></span>
            </button>
        </div>
    </form>
</x-guest-layout>
