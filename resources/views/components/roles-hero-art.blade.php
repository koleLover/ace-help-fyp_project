{{-- Hero illustration for Explore Roles: four role cards connected to one ACE platform --}}
@php
    $cards = [
        ['x' => 70,  'y' => 92,  'c' => '#3b8cf0', 'd' => '-0.6s', 'depth' => 18],
        ['x' => 170, 'y' => 28,  'c' => '#8b6cf6', 'd' => '-1.9s', 'depth' => 12],
        ['x' => 316, 'y' => 28,   'c' => '#2fbf8a', 'd' => '-3.0s', 'depth' => 8],
        ['x' => 416, 'y' => 92,  'c' => '#ff9a4d', 'd' => '-1.2s', 'depth' => 12],
    ];
@endphp
<svg class="gi-hero-art" viewBox="0 0 560 340" role="img" aria-label="Four ACE roles connected to one platform" xmlns="http://www.w3.org/2000/svg">
    <defs>
        <linearGradient id="rh-glass" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ffffff" stop-opacity=".97"/><stop offset="1" stop-color="#c7dcfa" stop-opacity=".85"/></linearGradient>
        <linearGradient id="rh-top" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ffffff"/><stop offset="1" stop-color="#dbe8fb"/></linearGradient>
        <radialGradient id="rh-halo" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#ffffff" stop-opacity=".85"/><stop offset="1" stop-color="#8fbcf8" stop-opacity="0"/></radialGradient>
        <filter id="rh-shadow" x="-30%" y="-30%" width="160%" height="170%"><feDropShadow dx="0" dy="14" stdDeviation="11" flood-color="#0a2853" flood-opacity=".28"/></filter>
    </defs>

    <ellipse cx="280" cy="190" rx="270" ry="150" fill="url(#rh-halo)"/>
    <ellipse cx="280" cy="262" rx="250" ry="52" fill="none" stroke="#fff" stroke-opacity=".85" stroke-width="3"/>
    <ellipse cx="280" cy="262" rx="236" ry="45" fill="none" stroke="#8fbcf8" stroke-opacity=".6" stroke-width="2"/>

    {{-- connectors from each role card to the platform --}}
    <g stroke="#a9cdfa" stroke-width="3" stroke-dasharray="3 8" stroke-linecap="round" fill="none">
        @foreach ($cards as $c)
            <path d="M{{ $c['x'] + 36 }} {{ $c['y'] + 74 }} Q {{ $c['x'] + 36 }} 200 280 214"/>
        @endforeach
    </g>

    {{-- ACE platform --}}
    <g filter="url(#rh-shadow)">
        <polygon points="130,238 280,300 430,238 430,254 280,316 130,254" fill="#1257b6"/>
        <polygon points="130,226 280,288 430,226 430,238 280,300 130,238" fill="#2f7be8"/>
        <polygon points="280,164 430,226 280,288 130,226" fill="url(#rh-top)" stroke="#fff" stroke-width="6" stroke-linejoin="round"/>
        <g transform="translate(280 230) skewY(-4)">
            <text x="0" y="0" text-anchor="middle" font-family="'Open Sans', sans-serif" font-size="52" font-weight="800" font-style="italic" fill="#2f7be8">ACE</text>
        </g>
    </g>

    {{-- role cards --}}
    @foreach ($cards as $c)
        <g class="ha-par" data-depth="{{ $c['depth'] }}">
            <g class="ha-float" style="--d: {{ $c['d'] }}"><g filter="url(#rh-shadow)" transform="translate({{ $c['x'] }} {{ $c['y'] }})">
                <rect width="74" height="74" rx="18" fill="url(#rh-glass)" stroke="#fff" stroke-width="2.5"/>
                <circle cx="37" cy="29" r="11" fill="{{ $c['c'] }}"/>
                <path d="M17 58c1-12 9-17 20-17s19 5 20 17z" fill="{{ $c['c'] }}"/>
            </g></g>
        </g>
    @endforeach

    <g fill="#fff" opacity=".95"><path d="M40 40l3 7 7 3-7 3-3 7-3-7-7-3 7-3z"/><path d="M520 200l2.4 5.6 5.6 2.4-5.6 2.4-2.4 5.6-2.4-5.6-5.6-2.4 5.6-2.4z"/></g>
</svg>
