<x-guest-layout title="Masuk" kicker="Akun BengTix" heading="Masuk ke akunmu" sub="Login untuk checkout tiket dan melihat riwayat pembelian.">
    @if (session('status'))
        <div class="bt-status" role="status" style="margin-top: 20px">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="bt-form" novalidate>
        @csrf

        <!-- Email Address -->
        <div class="bt-field">
            <label for="email" class="bt-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                class="bt-input @error('email') is-invalid @enderror" placeholder="nama@email.com">
            @error('email')
                <p class="bt-error">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="bt-field">
            <div class="bt-field__row">
                <label for="password" class="bt-label">Password</label>
                @if (Route::has('password.request'))
                    <a class="bt-link-inline" href="{{ route('password.request') }}">Lupa password?</a>
                @endif
            </div>
            <div class="bt-password">
                <input id="password" type="password" name="password" required autocomplete="current-password"
                    class="bt-input @error('password') is-invalid @enderror" placeholder="Masukkan password">
                <button type="button" class="bt-password__toggle" data-password-toggle="password" aria-label="Tampilkan password">Lihat</button>
            </div>
            @error('password')
                <p class="bt-error">{{ $message }}</p>
            @enderror
        </div>

        <!-- Remember Me -->
        <label for="remember_me" class="bt-check">
            <input id="remember_me" type="checkbox" name="remember">
            <span>Ingat saya di perangkat ini</span>
        </label>

        <div class="bt-form__actions">
            <button type="submit" class="btn bt-btn bt-btn--accent bt-btn--block">
                <span class="bt-btn__label">Masuk</span>
                <span class="bt-btn__disc" aria-hidden="true"><x-user.icon name="arrow" /></span>
            </button>
        </div>
    </form>

    <p class="bt-auth__alt" style="margin-top: 18px">
        Belum punya akun?
        <a href="{{ route('register') }}">Register</a>
    </p>

    <div class="bt-demo">
        <p class="bt-demo__title">Akun demo seeder</p>
        <div class="bt-demo__row">
            <span>Admin — <code>admin@gmail.com</code></span>
            <button type="button" class="bt-demo__btn" data-fill-email="admin@gmail.com" data-fill-password="password">Isi otomatis</button>
        </div>
        <div class="bt-demo__row">
            <span>User — <code>user@gmail.com</code></span>
            <button type="button" class="bt-demo__btn" data-fill-email="user@gmail.com" data-fill-password="password">Isi otomatis</button>
        </div>
    </div>
</x-guest-layout>
