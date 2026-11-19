{{-- CivicPatrol mark, direction B "Pin on the road" (DESIGN.md, Logo): a green map pin with a yellow
     check. This is the small form (no road) for the navbar, sidebars and favicons; the white edge keeps
     the green readable on asphalt. Full mark with the road: public/images/logo-mark.svg. --}}
<svg {{ $attributes->merge(['class' => 'cp-logo-mark']) }} viewBox="-8 -8 216 216" width="40" height="40" aria-hidden="true" focusable="false">
    <path d="M100 8 C58 8 28 38 28 78 C28 126 84 172 100 192 C116 172 172 126 172 78 C172 38 142 8 100 8 Z"
        fill="#0b5134" stroke="#ffffff" stroke-width="12" stroke-linejoin="round" paint-order="stroke"/>
    <circle cx="100" cy="78" r="40" fill="#ffc414"/>
    <path d="M80 79 L95 94 L122 66" fill="none" stroke="#111412" stroke-width="13" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
