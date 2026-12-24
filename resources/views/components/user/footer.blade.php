<footer class="bt-footer">
    <div class="bt-container">
        <div class="bt-footer__top">
            <div>
                <p class="bt-footer__cta">Siap amankan kursi buat momen berikutnya?</p>
                <div class="bt-footer__actions">
                    <a href="{{ route('home') }}#events" class="btn bt-btn">
                        <span class="bt-btn__label">Jelajahi Event</span>
                        <span class="bt-btn__disc" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M5 12h13M13 6l6 6-6 6"/></svg>
                        </span>
                    </a>
                    @auth
                        <a href="{{ route('orders.index') }}" class="btn bt-btn bt-btn--ghost">Riwayat Pembelian</a>
                    @else
                        <a href="{{ route('register') }}" class="btn bt-btn bt-btn--ghost">Buat Akun</a>
                    @endauth
                </div>
            </div>

            <div>
                <nav class="bt-footer__links" aria-label="Navigasi footer">
                    <a href="{{ route('home') }}" class="bt-footer__link">Event</a>
                    <a href="{{ route('home') }}#cara-pesan" class="bt-footer__link">Cara Pesan</a>
                    @auth
                        <a href="{{ route('orders.index') }}" class="bt-footer__link">Riwayat</a>
                    @else
                        <a href="{{ route('login') }}" class="bt-footer__link">Login</a>
                    @endauth
                </nav>
                <p class="bt-footer__note">Beli tiket, auto asik.</p>
            </div>
        </div>

        <p class="bt-footer__word" aria-hidden="true">BengTix</p>

        <div class="bt-footer__legal">
            <span>© {{ date('Y') }} BengTix. Semua hak dilindungi.</span>
            <span>Proyek simulasi pemesanan tiket event — tanpa pembayaran.</span>
        </div>
    </div>
</footer>
