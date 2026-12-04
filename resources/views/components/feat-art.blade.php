@props(['k' => 'templates'])
{{-- 3D-style illustration for one of the six "What ACE can do" cards. Colours come from --a / --a2 / --p on the card. --}}
@php($u = 'fa'.substr(md5(uniqid('', true)), 0, 6))
<svg {{ $attributes->merge(['class' => 'gi3-art', 'viewBox' => '0 0 132 132']) }} aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
    <defs>
        <radialGradient id="h{{ $u }}" cx=".5" cy=".45" r=".6"><stop offset="0" style="stop-color: var(--a); stop-opacity: .3"/><stop offset="1" style="stop-color: var(--a); stop-opacity: 0"/></radialGradient>
        <linearGradient id="f{{ $u }}" x1="0" y1="0" x2="1" y2="1"><stop offset="0" style="stop-color: var(--a)"/><stop offset="1" style="stop-color: var(--a2)"/></linearGradient>
        <linearGradient id="w{{ $u }}" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ffffff"/><stop offset="1" stop-color="#d9e7fb"/></linearGradient>
        <linearGradient id="g{{ $u }}" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#fff" stop-opacity=".5"/><stop offset=".6" stop-color="#fff" stop-opacity="0"/></linearGradient>
    </defs>
    <ellipse cx="66" cy="118" rx="42" ry="7" fill="#0a2853" opacity=".13"/>
    <circle cx="66" cy="66" r="54" fill="url(#h{{ $u }})"/>
    <g class="gi3-art__block">
    @switch($k)
        @case('templates')
            <rect x="22" y="30" width="62" height="80" rx="9" style="fill: var(--a)" opacity=".35" transform="rotate(-9 53 70)"/>
            <rect x="34" y="22" width="66" height="86" rx="10" style="fill: var(--a2)" transform="translate(0 5)"/>
            <rect x="34" y="22" width="66" height="86" rx="10" fill="url(#w{{ $u }})" stroke="#fff" stroke-width="2"/>
            <rect x="44" y="36" width="34" height="7" rx="3.5" style="fill: var(--a)" opacity=".75"/>
            <rect x="44" y="50" width="46" height="6" rx="3" style="fill: var(--a)" opacity=".4"/>
            <rect x="44" y="62" width="46" height="6" rx="3" style="fill: var(--a)" opacity=".4"/>
            <rect x="44" y="74" width="30" height="6" rx="3" style="fill: var(--a)" opacity=".25"/>
            <circle cx="96" cy="98" r="19" style="fill: var(--a2)"/><circle cx="96" cy="94" r="19" fill="url(#f{{ $u }})" stroke="#fff" stroke-width="3"/>
            <path d="M96 84v20M86 94h20" stroke="#fff" stroke-width="5" stroke-linecap="round"/>
            @break
        @case('esign')
            <path d="M18 78l64-26 36 22-60 30z" style="fill: var(--a2)" transform="translate(0 8)"/>
            <path d="M18 78l64-26 36 22-60 30z" fill="url(#w{{ $u }})" stroke="#fff" stroke-width="2"/>
            <path d="M40 80c6-10 10-10 12-2s6 6 12-2 10-2 14-4" fill="none" style="stroke: var(--a2)" stroke-width="3.4" stroke-linecap="round"/>
            <g transform="translate(78 14) rotate(34)"><rect x="0" y="0" width="14" height="58" rx="5" fill="url(#f{{ $u }})"/><rect x="0" y="0" width="14" height="58" rx="5" fill="url(#g{{ $u }})"/><rect x="0" y="-8" width="14" height="10" rx="5" style="fill: var(--a2)"/><path d="M0 58l7 16 7-16z" fill="#f3d6b8"/><path d="M4 70l3 6 3-6z" style="fill: var(--a2)"/></g>
            @break
        @case('shares')
            <rect x="20" y="26" width="76" height="82" rx="10" style="fill: var(--a2)" transform="translate(0 5)"/>
            <rect x="20" y="26" width="76" height="82" rx="10" fill="url(#w{{ $u }})" stroke="#fff" stroke-width="2"/>
            <rect x="32" y="40" width="40" height="7" rx="3.5" style="fill: var(--a)" opacity=".75"/>
            <rect x="32" y="54" width="52" height="6" rx="3" style="fill: var(--a)" opacity=".4"/>
            <rect x="32" y="66" width="52" height="6" rx="3" style="fill: var(--a)" opacity=".4"/>
            <rect x="32" y="78" width="30" height="6" rx="3" style="fill: var(--a)" opacity=".25"/>
            <path d="M86 98l-8 22 12-6 6 10 6-24z" fill="#2f7be8"/>
            <circle cx="96" cy="90" r="20" fill="url(#f{{ $u }})" stroke="#fff" stroke-width="3"/>
            <path d="m96 78 3.6 7.3 8 1.2-5.8 5.6 1.4 8L96 96.2l-7.2 3.9 1.4-8-5.8-5.6 8-1.2z" fill="#fff"/>
            @break
        @case('einvoice')
            <rect x="24" y="24" width="72" height="88" rx="10" style="fill: var(--a2)" transform="translate(0 5)"/>
            <rect x="24" y="24" width="72" height="88" rx="10" fill="url(#w{{ $u }})" stroke="#fff" stroke-width="2"/>
            <text x="34" y="46" font-family="'Open Sans', sans-serif" font-size="13" font-weight="800" style="fill: var(--a2)">INVOICE</text>
            <rect x="34" y="56" width="50" height="6" rx="3" style="fill: var(--a)" opacity=".5"/>
            <rect x="34" y="68" width="50" height="6" rx="3" style="fill: var(--a)" opacity=".35"/>
            <rect x="34" y="80" width="30" height="6" rx="3" style="fill: var(--a)" opacity=".25"/>
            <circle cx="94" cy="98" r="19" style="fill: var(--a2)"/><circle cx="94" cy="94" r="19" fill="url(#f{{ $u }})" stroke="#fff" stroke-width="3"/>
            <path d="m85 94 7 7 13-14" fill="none" stroke="#fff" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
            @break
        @case('ezopt')
            <g fill="url(#f{{ $u }})"><circle cx="44" cy="46" r="13"/><path d="M22 84c1-14 10-20 22-20s21 6 22 20z"/></g>
            <g style="fill: var(--a)" opacity=".75"><circle cx="78" cy="38" r="11"/><path d="M60 72c1-12 8-17 18-17s17 5 18 17z"/></g>
            <g style="fill: var(--a2)" opacity=".55"><circle cx="24" cy="62" r="9"/><path d="M8 90c1-10 7-14 16-14s13 4 14 14z"/></g>
            <g transform="translate(92 92)">
                <circle r="19" fill="none" style="stroke: var(--a2)" stroke-width="9" stroke-dasharray="6.5 5.6" transform="translate(0 4)"/>
                <circle r="19" fill="none" stroke="#fff" stroke-width="9" stroke-dasharray="6.5 5.6"/>
                <circle r="15" fill="url(#f{{ $u }})"/><circle r="6" fill="#fff"/>
            </g>
            @break
        @case('ekyc')
            <path d="M66 18l36 13v28c0 24-15 38-36 47-21-9-36-23-36-47V31z" style="fill: var(--a2)" transform="translate(0 6)"/>
            <path d="M66 18l36 13v28c0 24-15 38-36 47-21-9-36-23-36-47V31z" fill="url(#f{{ $u }})"/>
            <path d="M66 18l36 13v28c0 24-15 38-36 47-21-9-36-23-36-47V31z" fill="url(#g{{ $u }})"/>
            <circle cx="66" cy="50" r="11" fill="#fff"/><path d="M46 80c1-12 9-18 20-18s19 6 20 18z" fill="#fff"/>
            <circle cx="94" cy="92" r="17" fill="#2fbf8a" stroke="#fff" stroke-width="3"/>
            <path d="m86 92 6 6 11-12" fill="none" stroke="#fff" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>
            @break
    @endswitch
    </g>
    <circle class="gi3-art__orb" cx="112" cy="26" r="6" fill="#fff" style="stroke: var(--a)" stroke-width="2"/>
    <path class="gi3-art__orb gi3-art__orb--3" d="M16 30l2.4 5 5 2.4-5 2.4-2.4 5-2.4-5-5-2.4 5-2.4z" fill="#fff" style="stroke: var(--a)" stroke-width="1.2"/>
</svg>
