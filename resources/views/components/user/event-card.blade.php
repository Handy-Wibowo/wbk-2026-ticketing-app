@props(['title', 'date', 'location', 'price', 'image', 'href' => '#', 'category' => null, 'upcoming' => false, 'i' => 0])

@php
    // Format Indonesian price
    $formattedPrice = $price ? 'Rp ' . number_format($price, 0, ',', '.') : 'Harga tidak tersedia';

    $formattedDate = $date
        ? \Carbon\Carbon::parse($date)->locale('id')->translatedFormat('d M Y, H:i')
        : 'Tanggal tidak tersedia';

    // Safe image URL: use external URL if provided, otherwise use asset path
    $imagePath = str_starts_with($image ?? '', 'events/') ? $image : 'events/' . $image;
    $imageUrl = $image
        ? (filter_var($image, FILTER_VALIDATE_URL)
            ? $image
            : asset('images/' . $imagePath))
        : asset('images/konser.jpeg');
@endphp

<article class="bt-event-card" data-reveal style="--i: {{ $i }}">
    <a href="{{ $href }}" class="bt-event-card__link">
        <div class="bt-event-card__media">
            <img src="{{ $imageUrl }}" alt="{{ $title }}" loading="lazy">
            @if ($category)
                <span class="bt-badge bt-badge--glass bt-event-card__tag">{{ $category }}</span>
            @endif
            @if ($upcoming)
                <span class="bt-badge bt-badge--accent bt-event-card__tag bt-event-card__tag--right">Segera</span>
            @endif
        </div>

        <div class="bt-event-card__body">
            <h3 class="bt-event-card__title">{{ $title }}</h3>

            <div class="bt-event-card__meta">
                <span>
                    <x-user.icon name="calendar" />
                    {{ $formattedDate }}
                </span>
                <span>
                    <x-user.icon name="pin" />
                    {{ $location }}
                </span>
            </div>

            <div class="bt-event-card__foot">
                <div>
                    <span class="bt-event-card__label">Mulai dari</span>
                    <div class="bt-event-card__price">{{ $formattedPrice }}</div>
                </div>
                <span class="bt-round bt-event-card__go" aria-hidden="true">
                    <x-user.icon name="arrow" />
                </span>
            </div>
        </div>
    </a>
</article>
