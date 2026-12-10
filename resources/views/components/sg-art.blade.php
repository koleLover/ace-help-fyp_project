@props(['k' => 'firm'])
@php $u = 'sga-' . $k; @endphp
@if ($k === 'firm')
<svg viewBox="0 0 260 200" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Office building">
    <defs>
        <linearGradient id="{{ $u }}-side" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#7fdcb3"/><stop offset="1" stop-color="#3f9f78"/></linearGradient>
        <linearGradient id="{{ $u }}-top" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#e9fff5"/><stop offset="1" stop-color="#a9ecd0"/></linearGradient>
        <linearGradient id="{{ $u }}-ring" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#9be8c6"/><stop offset="1" stop-color="#4fbf93"/></linearGradient>
        <linearGradient id="{{ $u }}-glass" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#e7f5ff"/><stop offset="1" stop-color="#b6dcff"/></linearGradient>
        <pattern id="{{ $u }}-win" width="13" height="13" patternUnits="userSpaceOnUse"><rect width="13" height="13" fill="#f4fbff"/><rect x="2" y="2" width="9" height="9" rx="1.5" fill="url(#{{ $u }}-glass)"/></pattern>
        <filter id="{{ $u }}-blur" x="-20%" y="-50%" width="140%" height="200%"><feGaussianBlur stdDeviation="4"/></filter>
    </defs>
    <ellipse cx="130" cy="174" rx="94" ry="13" fill="#2e8b63" opacity=".28" filter="url(#{{ $u }}-blur)"/>
    <ellipse cx="130" cy="152" rx="114" ry="26" fill="none" stroke="url(#{{ $u }}-ring)" stroke-width="6" opacity=".9"/>
    <g>
        <polygon points="56,96 70,90 112,90 98,96" fill="url(#{{ $u }}-top)"/>
        <polygon points="98,96 112,90 112,148 98,154" fill="url(#{{ $u }}-side)"/>
        <rect x="56" y="96" width="42" height="58" fill="url(#{{ $u }}-win)"/>
    </g>
    <g>
        <polygon points="160,80 174,74 216,74 202,80" fill="url(#{{ $u }}-top)"/>
        <polygon points="202,80 216,74 216,148 202,154" fill="url(#{{ $u }}-side)"/>
        <rect x="160" y="80" width="42" height="74" fill="url(#{{ $u }}-win)"/>
    </g>
    <g>
        <polygon points="100,44 114,38 168,38 154,44" fill="url(#{{ $u }}-top)"/>
        <polygon points="154,44 168,38 168,150 154,156" fill="url(#{{ $u }}-side)"/>
        <rect x="100" y="44" width="54" height="112" fill="url(#{{ $u }}-win)"/>
        <rect x="116" y="30" width="22" height="14" rx="2" fill="url(#{{ $u }}-top)"/>
    </g>
    <path d="M16 152 A114 26 0 0 0 244 152" fill="none" stroke="url(#{{ $u }}-ring)" stroke-width="6" opacity=".95"/>
    <circle cx="224" cy="124" r="5" fill="#fff" opacity=".9"/><circle cx="36" cy="132" r="3.5" fill="#fff" opacity=".8"/>
</svg>
@elseif ($k === 'cosec')
<svg viewBox="0 0 260 200" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Group of people">
    <defs>
        <radialGradient id="{{ $u }}-glow" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#c9b6ff" stop-opacity=".75"/><stop offset="1" stop-color="#c9b6ff" stop-opacity="0"/></radialGradient>
        <radialGradient id="{{ $u }}-head" cx=".35" cy=".3" r=".8"><stop offset="0" stop-color="#d6c6ff"/><stop offset=".45" stop-color="#9a73ee"/><stop offset="1" stop-color="#5e35c9"/></radialGradient>
        <linearGradient id="{{ $u }}-body" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#a98bf6"/><stop offset="1" stop-color="#5a31c4"/></linearGradient>
        <linearGradient id="{{ $u }}-body2" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#c0a6ff"/><stop offset="1" stop-color="#7d55e0"/></linearGradient>
        <linearGradient id="{{ $u }}-ring" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#c4adff"/><stop offset="1" stop-color="#8e6aeb"/></linearGradient>
        <filter id="{{ $u }}-blur" x="-20%" y="-50%" width="140%" height="200%"><feGaussianBlur stdDeviation="4"/></filter>
    </defs>
    <circle cx="130" cy="96" r="92" fill="url(#{{ $u }}-glow)"/>
    <ellipse cx="130" cy="174" rx="92" ry="12" fill="#5a31c4" opacity=".28" filter="url(#{{ $u }}-blur)"/>
    <ellipse cx="130" cy="154" rx="112" ry="25" fill="none" stroke="url(#{{ $u }}-ring)" stroke-width="6" opacity=".9"/>
    <g>
        <path d="M54 158 C54 128 68 116 84 116 C100 116 112 128 112 158 Z" fill="url(#{{ $u }}-body2)"/>
        <circle cx="83" cy="92" r="17" fill="url(#{{ $u }}-head)"/>
    </g>
    <g>
        <path d="M148 158 C148 128 160 116 176 116 C192 116 206 128 206 158 Z" fill="url(#{{ $u }}-body2)"/>
        <circle cx="177" cy="92" r="17" fill="url(#{{ $u }}-head)"/>
    </g>
    <g>
        <path d="M86 166 C86 118 108 98 130 98 C152 98 174 118 174 166 Z" fill="url(#{{ $u }}-body)"/>
        <ellipse cx="116" cy="118" rx="9" ry="14" fill="#fff" opacity=".18" transform="rotate(-18 116 118)"/>
        <circle cx="130" cy="68" r="24" fill="url(#{{ $u }}-head)"/>
        <ellipse cx="121" cy="58" rx="7" ry="5" fill="#fff" opacity=".45"/>
    </g>
    <path d="M18 154 A112 25 0 0 0 242 154" fill="none" stroke="url(#{{ $u }}-ring)" stroke-width="6" opacity=".95"/>
    <circle cx="226" cy="118" r="5" fill="#fff" opacity=".9"/><circle cx="34" cy="128" r="3.5" fill="#fff" opacity=".8"/>
</svg>
@else
<svg viewBox="0 0 260 200" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Professional holding a checklist">
    <defs>
        <linearGradient id="{{ $u }}-suit" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#3b73d6"/><stop offset="1" stop-color="#17387f"/></linearGradient>
        <linearGradient id="{{ $u }}-skin" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ffe3d3"/><stop offset="1" stop-color="#efb594"/></linearGradient>
        <linearGradient id="{{ $u }}-ring" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#9cc8ff"/><stop offset="1" stop-color="#5b9df0"/></linearGradient>
        <linearGradient id="{{ $u }}-board" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#6fa1ee"/><stop offset="1" stop-color="#2f66c7"/></linearGradient>
        <radialGradient id="{{ $u }}-glow" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#bcd9ff" stop-opacity=".7"/><stop offset="1" stop-color="#bcd9ff" stop-opacity="0"/></radialGradient>
        <filter id="{{ $u }}-blur" x="-20%" y="-50%" width="140%" height="200%"><feGaussianBlur stdDeviation="4"/></filter>
    </defs>
    <circle cx="136" cy="100" r="92" fill="url(#{{ $u }}-glow)"/>
    <ellipse cx="130" cy="176" rx="90" ry="12" fill="#2f66c7" opacity=".25" filter="url(#{{ $u }}-blur)"/>
    <ellipse cx="130" cy="160" rx="108" ry="23" fill="none" stroke="url(#{{ $u }}-ring)" stroke-width="6" opacity=".9"/>
    <path d="M70 172 C70 130 92 114 122 112 L138 112 C168 114 190 130 190 172 Z" fill="url(#{{ $u }}-suit)"/>
    <polygon points="116,112 130,138 144,112" fill="#f7fbff"/>
    <polygon points="127,124 133,124 136,150 130,158 124,150" fill="#2a63d6"/>
    <polygon points="116,112 104,116 124,150 130,138" fill="#17387f" opacity=".7"/>
    <polygon points="144,112 156,116 136,150 130,138" fill="#17387f" opacity=".7"/>
    <rect x="122" y="98" width="16" height="16" rx="5" fill="url(#{{ $u }}-skin)"/>
    <circle cx="130" cy="82" r="22" fill="url(#{{ $u }}-skin)"/>
    <path d="M107 80 C105 56 122 50 134 50 C152 50 160 66 153 82 C148 70 134 66 120 71 C113 74 109 77 107 80 Z" fill="#1b2748"/>
    <ellipse cx="108" cy="86" rx="3.5" ry="6" fill="#e8a984"/>
    <g transform="rotate(8 178 130)">
        <rect x="152" y="96" width="54" height="70" rx="9" fill="url(#{{ $u }}-board)"/>
        <rect x="158" y="106" width="42" height="54" rx="4" fill="#fff"/>
        <rect x="167" y="92" width="24" height="12" rx="5" fill="#1b2748"/>
        <path d="M164 118 l4 4 7 -8" fill="none" stroke="#39b27c" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><rect x="180" y="116" width="15" height="4" rx="2" fill="#c9d7ef"/>
        <path d="M164 134 l4 4 7 -8" fill="none" stroke="#39b27c" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><rect x="180" y="132" width="15" height="4" rx="2" fill="#c9d7ef"/>
        <path d="M164 150 l4 4 7 -8" fill="none" stroke="#39b27c" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><rect x="180" y="148" width="15" height="4" rx="2" fill="#c9d7ef"/>
        </g>
    <path d="M168 134 C172 150 164 160 150 158 C148 150 156 142 168 134 Z" fill="url(#{{ $u }}-suit)"/>
    <circle cx="160" cy="156" r="7" fill="url(#{{ $u }}-skin)"/>
    <path d="M22 160 A108 23 0 0 0 238 160" fill="none" stroke="url(#{{ $u }}-ring)" stroke-width="6" opacity=".95"/>
    <circle cx="228" cy="122" r="5" fill="#fff" opacity=".9"/><circle cx="32" cy="132" r="3.5" fill="#fff" opacity=".8"/>
</svg>
@endif
