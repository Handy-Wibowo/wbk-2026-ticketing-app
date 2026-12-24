<x-guest-layout title="Lupa Password" kicker="Pemulihan Akun" heading="Lupa password?" sub="Masukkan email akunmu — kami kirimkan tautan untuk membuat password baru.">
    @if (session('status'))
        <div class="bt-status" role="status" style="margin-top: 20px">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="bt-form" novalidate>
        @csrf

        <div class="bt-field">
            <label for="email" class="bt-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                class="bt-input @error('email') is-invalid @enderror" placeholder="nama@email.com">
            @error('email')
                <p class="bt-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="bt-form__actions">
            <button type="submit" class="btn bt-btn bt-btn--accent bt-btn--block">
                <span class="bt-btn__label">Kirim Tautan Reset</span>
                <span class="bt-btn__disc" aria-hidden="true"><x-user.icon name="arrow" /></span>
            </button>
        </div>
    </form>

    <p class="bt-auth__alt" style="margin-top: 18px">
        Ingat passwordmu?
        <a href="{{ route('login') }}">Kembali ke login</a>
    </p>
</x-guest-layout>
