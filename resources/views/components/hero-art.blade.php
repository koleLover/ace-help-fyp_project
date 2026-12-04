{{-- Isometric illustration for the homepage hero: four clickable feature tiles around the ACE core --}}
@php
    $tiles = [
        ['x' => 112, 'y' => 118, 'href' => route('roles'), 'label' => 'Explore roles', 'w' => 132, 'icon' => 'team'],
        ['x' => 488, 'y' => 118, 'href' => route('general'), 'label' => 'General Info', 'w' => 132, 'icon' => 'gear'],
        ['x' => 112, 'y' => 352, 'href' => route('videos'), 'label' => 'Videos', 'w' => 100, 'icon' => 'play'],
        ['x' => 488, 'y' => 352, 'href' => route('modules.all'), 'label' => 'Modules', 'w' => 112, 'icon' => 'doc'],
    ];
@endphp
<svg class="hero-art" viewBox="0 0 600 500" role="group" aria-label="Quick links" xmlns="http://www.w3.org/2000/svg">
    <defs>
        <g id="ha-tile">
            <polygon points="-85,26 0,74 0,90 -85,42" fill="#2f7be8"/>
            <polygon points="0,74 85,26 85,42 0,90" fill="#1c5fc4"/>
            <polygon points="0,-22 85,26 0,74 -85,26" fill="#4b97f5" stroke="#4b97f5" stroke-width="8" stroke-linejoin="round"/>
            <polygon points="-85,0 0,48 0,62 -85,14" fill="#e9f0fb"/>
            <polygon points="0,48 85,0 85,14 0,62" fill="#d2e0f5"/>
            <polygon points="0,-48 85,0 0,48 -85,0" fill="url(#ha-top)" stroke="#ffffff" stroke-width="8" stroke-linejoin="round"/>
        </g>
        <linearGradient id="ha-top" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ffffff"/><stop offset="1" stop-color="#e4effd"/></linearGradient>
        <filter id="ha-shadow" x="-30%" y="-30%" width="160%" height="170%">
            <feDropShadow dx="0" dy="12" stdDeviation="10" flood-color="#1257b6" flood-opacity=".16"/>
        </filter>
    </defs>

    {{-- soft background and floor --}}
    <defs>
        <radialGradient id="ha-disc" cx=".5" cy=".42" r=".62"><stop offset="0" stop-color="#3f7fe6"/><stop offset=".6" stop-color="#1c4fb4"/><stop offset="1" stop-color="#0d2f78"/></radialGradient>
        <radialGradient id="ha-discglow" cx=".5" cy=".5" r=".5"><stop offset=".72" stop-color="#7fb0ff" stop-opacity="0"/><stop offset="1" stop-color="#7fb0ff" stop-opacity=".55"/></radialGradient>
    </defs>
    <circle cx="300" cy="250" r="244" fill="url(#ha-discglow)"/>
    <circle cx="300" cy="240" r="226" fill="url(#ha-disc)"/>
    <circle cx="300" cy="240" r="226" fill="none" stroke="#fff" stroke-opacity=".55" stroke-width="3"/>
    <circle cx="300" cy="240" r="196" fill="none" stroke="#fff" stroke-opacity=".18" stroke-width="2" stroke-dasharray="3 9"/>
    <ellipse cx="300" cy="448" rx="150" ry="16" fill="#071f55" opacity=".45"/>

    {{-- connectors --}}
    <g class="ha-flow" stroke="#ffffff" stroke-opacity=".85" stroke-width="4" stroke-linecap="round" fill="none">
        <path d="M196 132 L262 190"/><path d="M404 132 L338 190"/>
        <path d="M196 340 L262 282"/><path d="M404 340 L338 282"/>
    </g>
    <g fill="#fff" stroke="#8fbcf8" stroke-width="3">
        <circle cx="196" cy="132" r="7"/><circle cx="404" cy="132" r="7"/>
        <circle cx="196" cy="340" r="7"/><circle cx="404" cy="340" r="7"/>
    </g>

    {{-- central core --}}
    <g class="ha-par" data-depth="5">
    <ellipse class="ha-pulse" cx="300" cy="256" rx="104" ry="56" fill="none" stroke="#4b97f5" stroke-width="3"/>
    <ellipse class="ha-pulse ha-pulse--2" cx="300" cy="256" rx="104" ry="56" fill="none" stroke="#4b97f5" stroke-width="3"/>
    <g filter="url(#ha-shadow)">
        <ellipse cx="300" cy="268" rx="104" ry="56" fill="#2f7be8"/>
        <ellipse cx="300" cy="256" rx="104" ry="56" fill="#4b97f5"/>
        <ellipse cx="300" cy="246" rx="88" ry="47" fill="#ffffff"/>
    </g>
    <polygon points="300,176 342,200 342,246 300,270 258,246 258,200" fill="#fff" stroke="#e3ecf9" stroke-width="3" stroke-linejoin="round"/>
    <g class="ha-cube"><g transform="translate(300 224)">
        <polygon points="0,-22 20,-11 0,0 -20,-11" fill="#8fc0fa"/>
        <polygon points="-20,-11 0,0 0,24 -20,13" fill="#2f7be8"/>
        <polygon points="20,-11 0,0 0,24 20,13" fill="#1257b6"/>
    </g></g>
    </g>

    {{-- feature tiles: each one is a link --}}
    @foreach ($tiles as $t)
        <g class="ha-par" data-depth="{{ $loop->index % 2 ? 12 : 9 }}">
        <a class="ha-link" href="{{ $t['href'] }}" aria-label="{{ $t['label'] }}" @if (!empty($t['external'])) target="_blank" rel="noreferrer" @endif>
            <g class="ha-float" style="--d: {{ $loop->index * -1.1 }}s"><g class="ha-lift">
                <g filter="url(#ha-shadow)"><use href="#ha-tile" x="{{ $t['x'] }}" y="{{ $t['y'] }}"/></g>
                <g transform="translate({{ $t['x'] }} {{ $t['y'] + 6 }})">
                    @if ($t['icon'] === 'team')
                        <circle cx="-26" cy="-20" r="6" fill="#8fbcf8"/><path d="M-38 2C-38-10-32-13-26-13S-14-10-14 2Z" fill="#8fbcf8"/>
                        <circle cx="26" cy="-20" r="6" fill="#8fbcf8"/><path d="M14 2C14-10 20-13 26-13S38-10 38 2Z" fill="#8fbcf8"/>
                        <circle cx="0" cy="-28" r="10" fill="#2f7be8"/><path d="M-22 2C-22-14-12-18 0-18S22-14 22 2Z" fill="#2f7be8"/>
                    @elseif ($t['icon'] === 'gear')
                        <circle cx="-8" cy="-28" r="10" fill="#2f7be8"/><path d="M-30 2C-30-14-20-18-8-18S14-14 14 2Z" fill="#2f7be8"/>
                        <circle cx="24" cy="-6" r="11" fill="none" stroke="#2f7be8" stroke-width="5" stroke-dasharray="5 4.4"/>
                        <circle cx="24" cy="-6" r="7" fill="#2f7be8"/><circle cx="24" cy="-6" r="3" fill="#fff"/>
                    @elseif ($t['icon'] === 'play')
                        <rect x="-30" y="-42" width="60" height="42" rx="8" fill="#2f7be8"/>
                        <rect x="-24" y="-36" width="48" height="30" rx="4" fill="#8fbcf8"/>
                        <polygon points="-7,-32 -7,-10 13,-21" fill="#fff"/>
                        <rect x="-14" y="4" width="28" height="5" rx="2.5" fill="#8fbcf8"/>
                    @else
                        <rect x="-24" y="-44" width="48" height="54" rx="7" fill="#2f7be8"/>
                        <rect x="-18" y="-37" width="36" height="42" rx="3" fill="#fff"/>
                        <rect x="-10" y="-49" width="20" height="9" rx="3" fill="#8fbcf8"/>
                        <g stroke="#8fbcf8" stroke-width="4" stroke-linecap="round"><path d="M-12 -24 H6"/><path d="M-12 -14 H2"/><path d="M-12 -4 H-2"/></g>
                        <circle cx="14" cy="0" r="13" fill="#2f7be8" stroke="#fff" stroke-width="3"/>
                        <path d="M8 0 l5 5 l9 -10" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
                    @endif
                </g>
            </g>
            <g class="ha-label" transform="translate({{ $t['x'] }} {{ $t['y'] + 116 }})">
                <rect x="-{{ $t['w'] / 2 }}" y="-16" width="{{ $t['w'] }}" height="32" rx="16"/>
                <text y="5" text-anchor="middle">{{ $t['label'] }}</text>
            </g>
            </g>
        </a>
        </g>
    @endforeach
</svg>
