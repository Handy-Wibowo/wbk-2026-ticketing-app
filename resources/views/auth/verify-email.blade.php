<x-guest-layout title="Verifikasi Email" kicker="Verifikasi Akun" heading="Cek emailmu" sub="Terima kasih sudah mendaftar! Sebelum mulai, verifikasi emailmu lewat tautan yang baru saja kami kirim. Jika tidak menerima email, kami dengan senang hati mengirim ulang.">
    @if (session('status') == 'verification-link-sent')
        <div class="bt-status" role="status" style="margin-top: 20px">
            Tautan verifikasi baru telah dikirim ke alamat email yang kamu gunakan saat mendaftar.
        </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}" class="bt-form">
        @csrf
        <button type="submit" class="btn bt-btn bt-btn--accent bt-btn--block">
            <span class="bt-btn__label">Kirim Ulang Email Verifikasi</span>
            <span class="bt-btn__disc" aria-hidden="true"><x-user.icon name="arrow" /></span>
        </button>
    </form>

    <form method="POST" action="{{ route('logout') }}" style="margin-top: 14px; text-align: center">
        @csrf
        <button type="submit" class="bt-link-inline" style="background: none; border: 0; cursor: pointer">Log Out</button>
    </form>
</x-guest-layout>
