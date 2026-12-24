<x-guest-layout title="Register" kicker="Akun BengTix" heading="Buat akun baru" sub="Daftar gratis untuk mulai memesan tiket event.">
    <form method="POST" action="{{ route('register') }}" class="bt-form" novalidate>
        @csrf

        <!-- Name -->
        <div class="bt-field">
            <label for="name" class="bt-label">Nama</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                class="bt-input @error('name') is-invalid @enderror" placeholder="Nama lengkap">
            @error('name')
                <p class="bt-error">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email Address -->
        <div class="bt-field">
            <label for="email" class="bt-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                class="bt-input @error('email') is-invalid @enderror" placeholder="nama@email.com">
            @error('email')
                <p class="bt-error">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="bt-field">
            <label for="password" class="bt-label">Password</label>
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
                    class="bt-input @error('password_confirmation') is-invalid @enderror" placeholder="Ulangi password">
                <button type="button" class="bt-password__toggle" data-password-toggle="password_confirmation" aria-label="Tampilkan password">Lihat</button>
            </div>
            @error('password_confirmation')
                <p class="bt-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="bt-form__actions">
            <button type="submit" class="btn bt-btn bt-btn--accent bt-btn--block">
                <span class="bt-btn__label">Register</span>
                <span class="bt-btn__disc" aria-hidden="true"><x-user.icon name="arrow" /></span>
            </button>
        </div>
    </form>

    <p class="bt-auth__alt" style="margin-top: 18px">
        Sudah punya akun?
        <a href="{{ route('login') }}">Masuk</a>
    </p>
</x-guest-layout>
