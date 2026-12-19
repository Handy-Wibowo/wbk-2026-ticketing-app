@props(['name' => 'arrow'])

<svg {{ $attributes->merge(['viewBox' => '0 0 24 24', 'width' => '18', 'height' => '18', 'fill' => 'none', 'stroke' => 'currentColor', 'stroke-width' => '2', 'stroke-linecap' => 'round', 'stroke-linejoin' => 'round', 'aria-hidden' => 'true']) }}>
    @switch($name)
        @case('arrow')
            <path d="M5 12h13M13 6l6 6-6 6"/>
            @break
        @case('calendar')
            <rect x="3" y="4" width="18" height="18" rx="3"/>
            <path d="M16 2v4M8 2v4M3 10h18"/>
            @break
        @case('pin')
            <path d="M12 21s7-5.6 7-11a7 7 0 1 0-14 0c0 5.4 7 11 7 11z"/>
            <circle cx="12" cy="10" r="2.5"/>
            @break
        @case('search')
            <circle cx="11" cy="11" r="7"/>
            <path d="m20 20-3.2-3.2"/>
            @break
        @case('menu')
            <path d="M4 8h16M4 16h16"/>
            @break
        @case('close')
            <path d="M6 6l12 12M18 6L6 18"/>
            @break
        @case('ticket')
            <path d="M3 9V7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v2a3 3 0 0 0 0 6v2a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-2a3 3 0 0 0 0-6Z"/>
            <path d="M13 5v2M13 11v2M13 17v2"/>
            @break
        @case('receipt')
            <path d="M5 3h14v18l-2.3-1.5L14.4 21 12 19.5 9.6 21l-2.3-1.5L5 21V3z"/>
            <path d="M9 8h6M9 12h6M9 16h3"/>
            @break
        @case('check')
            <path d="m5 12 5 5L20 7"/>
            @break
        @case('clock')
            <circle cx="12" cy="12" r="9"/>
            <path d="M12 7v5l3 2"/>
            @break
        @case('logout')
            <path d="M10 17v-2h4v-2h-4v-2l-5 3 5 3m9-12H5q-.825 0-1.413.588T3 7v10q0 .825.587 1.413T5 19h14q.825 0 1.413-.587T21 17v-3h-2v3H5V7h14v3h2V7q0-.825-.587-1.413T19 5z"/>
            @break
        @case('grid')
            <rect x="3" y="3" width="7" height="7" rx="1.5"/>
            <rect x="14" y="3" width="7" height="7" rx="1.5"/>
            <rect x="3" y="14" width="7" height="7" rx="1.5"/>
            <rect x="14" y="14" width="7" height="7" rx="1.5"/>
            @break
        @case('history')
            <path d="M3 12a9 9 0 1 0 3-6.7L3 8"/>
            <path d="M3 3v5h5"/>
            <path d="M12 7v5l3 2"/>
            @break
        @case('edit')
            <path d="M12 20h9"/>
            <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/>
            @break
        @case('trash')
            <path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v6M14 11v6"/>
            @break
        @case('plus')
            <path d="M12 5v14M5 12h14"/>
            @break
        @case('eye')
            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
            <circle cx="12" cy="12" r="3"/>
            @break
        @case('external')
            <path d="M14 4h6v6M20 4l-9 9M10 6H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-4"/>
            @break
        @case('tag')
            <path d="M20.6 13.4 12 22l-9-9V4h9l8.6 8.6a1 1 0 0 1 0 1.4Z"/>
            <circle cx="7.5" cy="7.5" r="1.5"/>
            @break
        @case('image')
            <rect x="3" y="3" width="18" height="18" rx="3"/>
            <circle cx="8.5" cy="8.5" r="1.5"/>
            <path d="m21 15-5-5L5 21"/>
            @break
        @case('users')
            <circle cx="9" cy="8" r="3.5"/>
            <path d="M2 21c0-3.3 3.1-5.5 7-5.5s7 2.2 7 5.5"/>
            <path d="M16 4.5a3.5 3.5 0 0 1 0 7M22 21c0-2.7-1.8-4.6-4.5-5.2"/>
            @break
        @case('left')
            <path d="M19 12H6M11 6l-6 6 6 6"/>
            @break
    @endswitch
</svg>
