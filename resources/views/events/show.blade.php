<x-layouts.app :title="$event->judul . ' — BengTix'">
    <section class="bt-page">
        <div class="bt-container">
            <nav class="bt-crumbs" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('home') }}#events">Event</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">{{ $event->judul }}</span>
            </nav>

            <div class="bt-detail-grid">
                {{-- Left / Main --}}
                <div class="bt-detail-main">
                    <article class="card bt-panel" data-reveal>
                        <div class="bt-event-hero__media">
                            <img src="{{ $event->imageUrl() }}" alt="{{ $event->judul }}">
                        </div>

                        <div class="bt-panel__body">
                            <div class="bt-event-hero__tags">
                                <span class="bt-badge bt-badge--accent">{{ $event->kategori?->nama ?? 'Tanpa Kategori' }}</span>
                                <span class="bt-badge">{{ $event->user?->name ?? 'Penyelenggara' }}</span>
                            </div>

                            <h1 class="bt-event-hero__title">{{ $event->judul }}</h1>

                            <div class="bt-event-hero__meta">
                                <span>
                                    <x-user.icon name="calendar" />
                                    {{ \Carbon\Carbon::parse($event->tanggal_waktu)->locale('id')->translatedFormat('d F Y, H:i') }}
                                </span>
                                <span>
                                    <x-user.icon name="pin" />
                                    {{ $event->lokasi }}
                                </span>
                            </div>

                            <p class="bt-prose">{{ $event->deskripsi }}</p>
                        </div>
                    </article>

                    <section class="card bt-panel" aria-labelledby="tickets-title" data-reveal style="--i: 1">
                        <div class="bt-tickets__head">
                            <h2 id="tickets-title" class="bt-tickets__title">Pilih Tiket</h2>
                            <p class="bt-tickets__sub">Tentukan jumlah tiket yang ingin dipesan. Stok otomatis berkurang setelah checkout.</p>
                        </div>

                        <div class="bt-ticket-list">
                            @forelse ($event->tikets as $tiket)
                                <article class="bt-ticket">
                                    <div>
                                        <div class="bt-ticket__head">
                                            <h3 class="bt-ticket__type">{{ $tiket->tipe }}</h3>
                                            @if ($tiket->stok > 0)
                                                <span class="bt-badge bt-badge--accent">Tersedia</span>
                                            @else
                                                <span class="bt-badge bt-badge--ink">Stok habis</span>
                                            @endif
                                        </div>
                                        <p class="bt-ticket__stock">
                                            Stok: <span id="stock-{{ $tiket->id }}">{{ $tiket->stok }}</span>
                                        </p>
                                        <div class="bt-ticket__price">
                                            {{ $tiket->harga ? 'Rp ' . number_format($tiket->harga, 0, ',', '.') : 'Gratis' }}
                                        </div>
                                    </div>

                                    <div class="bt-ticket__controls">
                                        <div class="bt-stepper">
                                            <button type="button" class="bt-stepper__btn" data-action="dec"
                                                data-id="{{ $tiket->id }}" aria-label="Kurangi satu">−</button>
                                            <input id="qty-{{ $tiket->id }}" type="number" min="0"
                                                max="{{ $tiket->stok }}" value="0" class="bt-stepper__input"
                                                data-id="{{ $tiket->id }}" aria-label="Jumlah tiket {{ $tiket->tipe }}" />
                                            <button type="button" class="bt-stepper__btn" data-action="inc"
                                                data-id="{{ $tiket->id }}" aria-label="Tambah satu">+</button>
                                        </div>
                                        <div class="bt-ticket__subtotal">
                                            Subtotal: <span id="subtotal-{{ $tiket->id }}">Rp 0</span>
                                        </div>
                                    </div>
                                </article>
                            @empty
                                <div class="bt-alert">
                                    <x-user.icon name="ticket" />
                                    <span>Tiket belum tersedia untuk acara ini.</span>
                                </div>
                            @endforelse
                        </div>
                    </section>
                </div>

                {{-- Right / Summary --}}
                <aside class="bt-summary" data-reveal style="--i: 2">
                    <h2 class="bt-summary__title">Ringkasan Pembelian</h2>

                    <div class="bt-summary__row">
                        <span>Item</span>
                        <span class="bt-summary__value" id="summaryItems">0</span>
                    </div>
                    <div class="bt-summary__divider"></div>
                    <div class="bt-summary__row">
                        <span>Total</span>
                        <strong id="summaryTotal">Rp 0</strong>
                    </div>
                    <div class="bt-summary__divider"></div>

                    <div id="selectedList" class="bt-summary__items">
                        <p class="bt-summary__note">Belum ada tiket dipilih</p>
                    </div>

                    @auth
                        <button id="checkoutButton" type="button" class="btn bt-btn bt-btn--accent bt-btn--block"
                            onclick="openCheckout()" disabled>
                            <span class="bt-btn__label">Checkout</span>
                            <span class="bt-btn__disc" aria-hidden="true"><x-user.icon name="arrow" /></span>
                        </button>
                    @else
                        <a href="{{ route('login') }}" class="btn bt-btn bt-btn--accent bt-btn--block">
                            <span class="bt-btn__label">Login untuk Checkout</span>
                            <span class="bt-btn__disc" aria-hidden="true"><x-user.icon name="arrow" /></span>
                        </a>
                    @endauth
                </aside>
            </div>
        </div>

        {{-- Checkout Modal --}}
        <dialog id="checkout_modal" class="modal bt-modal">
            <form method="dialog" class="modal-box bt-modal__box">
                <h2 class="bt-modal__title">Konfirmasi Pembelian</h2>

                <div id="modalItems" class="bt-modal__items">
                    <p class="bt-summary__note">Belum ada item.</p>
                </div>

                <div class="bt-summary__divider"></div>

                <div class="bt-pay">
                    <p class="bt-label" id="paymentTitle">Metode Pembayaran</p>
                    <div class="bt-pay__options" role="radiogroup" aria-labelledby="paymentTitle">
                        @forelse ($paymentTypes as $paymentType)
                            <label class="bt-pay__option">
                                <input type="radio" name="tipe_pembayaran_id" value="{{ $paymentType->id }}" class="bt-pay__radio">
                                <span class="bt-pay__name">{{ $paymentType->nama }}</span>
                            </label>
                        @empty
                            <p class="bt-summary__note">Belum ada metode pembayaran tersedia.</p>
                        @endforelse
                    </div>
                    <p id="paymentError" class="bt-error" hidden>Pilih metode pembayaran terlebih dahulu.</p>
                </div>

                <div class="bt-summary__divider"></div>
                <div class="bt-summary__row">
                    <span>Total</span>
                    <strong id="modalTotal">Rp 0</strong>
                </div>

                <div class="modal-action bt-modal__actions">
                    <button class="btn bt-btn bt-btn--ghost bt-btn--sm bt-btn--solo" type="submit">Tutup</button>
                    <button class="btn bt-btn bt-btn--accent bt-btn--sm bt-btn--solo" type="button" id="confirmCheckout">Konfirmasi</button>
                </div>
            </form>
        </dialog>
    </section>

    <script>
        (function () {
            // Helper to format Indonesian currency
            const formatRupiah = (value) => {
                return 'Rp ' + Number(value).toLocaleString('id-ID');
            }

            const tickets = {
                @foreach ($event->tikets as $tiket)
                    {{ $tiket->id }}: {
                        id: {{ $tiket->id }},
                        price: {{ $tiket->harga ?? 0 }},
                        stock: {{ $tiket->stok }},
                        tipe: "{{ e($tiket->tipe) }}"
                    },
                @endforeach
            };

            const summaryItemsEl = document.getElementById('summaryItems');
            const summaryTotalEl = document.getElementById('summaryTotal');
            const selectedListEl = document.getElementById('selectedList');
            const checkoutButton = document.getElementById('checkoutButton');

            function updateSummary() {
                let totalQty = 0;
                let totalPrice = 0;
                let selectedHtml = '';

                Object.values(tickets).forEach(t => {
                    const qtyInput = document.getElementById('qty-' + t.id);
                    if (!qtyInput) return;
                    const qty = Number(qtyInput.value || 0);
                    if (qty > 0) {
                        totalQty += qty;
                        totalPrice += qty * t.price;
                        selectedHtml += `<div class="bt-line"><span>${t.tipe} x ${qty}</span><span>${formatRupiah(qty * t.price)}</span></div>`;
                    }
                });

                summaryItemsEl.textContent = totalQty;
                summaryTotalEl.textContent = formatRupiah(totalPrice);
                selectedListEl.innerHTML = selectedHtml || '<p class="bt-summary__note">Belum ada tiket dipilih</p>';
                if (checkoutButton) checkoutButton.disabled = totalQty === 0;
            }

            // Wire up plus/minus buttons and manual input
            document.querySelectorAll('[data-action="inc"]').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const id = e.currentTarget.dataset.id;
                    const input = document.getElementById('qty-' + id)
                    const info = tickets[id];
                    if (!input || !info) return;
                    let val = Number(input.value || 0);
                    if (val < info.stock) val++;
                    input.value = val;
                    updateTicketSubtotal(id);
                    updateSummary();
                });
            });

            document.querySelectorAll('[data-action="dec"]').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const id = e.currentTarget.dataset.id;
                    const input = document.getElementById('qty-' + id);
                    if (!input) return;
                    let val = Number(input.value || 0);
                    if (val > 0) val--;
                    input.value = val;
                    updateTicketSubtotal(id);
                    updateSummary();
                });
            });

            document.querySelectorAll('input[id^="qty-"]').forEach(input => {
                input.addEventListener('change', (e) => {
                    const el = e.currentTarget;
                    const id = el.dataset.id;
                    const info = tickets[id];
                    let val = Number(el.value || 0);
                    if (val < 0) val = 0;
                    if (val > info.stock) val = info.stock;
                    el.value = val;
                    updateTicketSubtotal(id);
                    updateSummary();
                });
            });

            function updateTicketSubtotal(id) {
                const t = tickets[id];
                const qty = Number(document.getElementById('qty-' + id).value || 0);
                const subtotalEl = document.getElementById('subtotal-' + id);
                if (subtotalEl) subtotalEl.textContent = formatRupiah(qty * t.price);
            }

            // Checkout modal
            const paymentErrorEl = document.getElementById('paymentError');

            document.querySelectorAll('input[name="tipe_pembayaran_id"]').forEach(radio => {
                radio.addEventListener('change', () => {
                    if (paymentErrorEl) paymentErrorEl.hidden = true;
                });
            });

            window.openCheckout = function () {
                const modal = document.getElementById('checkout_modal');
                const modalItems = document.getElementById('modalItems');
                const modalTotal = document.getElementById('modalTotal');
                if (paymentErrorEl) paymentErrorEl.hidden = true;

                let itemsHtml = '';
                let total = 0;
                Object.values(tickets).forEach(t => {
                    const qty = Number(document.getElementById('qty-' + t.id).value || 0);
                    if (qty > 0) {
                        itemsHtml += `<div class="bt-line"><span>${t.tipe} x ${qty}</span><span>${formatRupiah(qty * t.price)}</span></div>`;
                        total += qty * t.price;
                    }
                });

                modalItems.innerHTML = itemsHtml || '<p class="bt-summary__note">Belum ada item.</p>';
                modalTotal.textContent = formatRupiah(total);

                if (typeof modal.showModal === 'function') {
                    modal.showModal();
                } else {
                    modal.setAttribute('open', '');
                }
            }

            document.getElementById('confirmCheckout').addEventListener('click', async () => {
                const btn = document.getElementById('confirmCheckout');
                btn.setAttribute('disabled', 'disabled');
                btn.textContent = 'Memproses...';

                // gather items
                const items = [];
                Object.values(tickets).forEach(t => {
                    const qty = Number(document.getElementById('qty-' + t.id).value || 0);
                    if (qty > 0) items.push({ tiket_id: t.id, jumlah: qty });
                });

                if (items.length === 0) {
                    alert('Tidak ada tiket dipilih');
                    btn.removeAttribute('disabled');
                    btn.textContent = 'Konfirmasi';
                    return;
                }

                const paymentRadio = document.querySelector('input[name="tipe_pembayaran_id"]:checked');
                if (!paymentRadio) {
                    if (paymentErrorEl) paymentErrorEl.hidden = false;
                    btn.removeAttribute('disabled');
                    btn.textContent = 'Konfirmasi';
                    return;
                }

                try {
                    const res = await fetch("{{ route('orders.store') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            event_id: {{ $event->id }},
                            tipe_pembayaran_id: Number(paymentRadio.value),
                            items
                        })
                    });

                    if (!res.ok) {
                        const text = await res.text();
                        let message = text || 'Gagal membuat pesanan';
                        try {
                            const parsed = JSON.parse(text);
                            message = parsed.message || message;
                        } catch (_) {
                            // keep raw text
                        }
                        throw new Error(message);
                    }

                    const data = await res.json();
                    // redirect to orders list
                    window.location.href = data.redirect || '{{ route('orders.index') }}';
                } catch (err) {
                    console.log(err);
                    alert('Terjadi kesalahan saat memproses pesanan: ' + err.message);
                    btn.removeAttribute('disabled');
                    btn.textContent = 'Konfirmasi';
                }
            });

            // init
            updateSummary();
        })();
    </script>
</x-layouts.app>
