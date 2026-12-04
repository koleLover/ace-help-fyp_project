@props(['slug' => 'e-kyc'])
{{-- One small 3D-style illustration per ACE module. Accent colours come from --a / --a2 / --p set on the card. --}}
@php($u = 'ma'.substr(md5(uniqid('', true)), 0, 6))
<svg {{ $attributes->merge(['class' => 'gi3-art', 'viewBox' => '0 0 132 132']) }} aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
    <defs>
        <radialGradient id="h{{ $u }}" cx=".5" cy=".45" r=".6"><stop offset="0" style="stop-color: var(--a); stop-opacity: .28"/><stop offset="1" style="stop-color: var(--a); stop-opacity: 0"/></radialGradient>
        <linearGradient id="f{{ $u }}" x1="0" y1="0" x2="1" y2="1"><stop offset="0" style="stop-color: var(--a)"/><stop offset="1" style="stop-color: var(--a2)"/></linearGradient>
        <linearGradient id="w{{ $u }}" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ffffff"/><stop offset="1" stop-color="#dbe8fb"/></linearGradient>
        <linearGradient id="g{{ $u }}" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#fff" stop-opacity=".5"/><stop offset=".6" stop-color="#fff" stop-opacity="0"/></linearGradient>
        <linearGradient id="y{{ $u }}" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ffe27a"/><stop offset="1" stop-color="#f0a21c"/></linearGradient>
    </defs>
    <ellipse cx="66" cy="117" rx="42" ry="7" fill="#0a2853" opacity=".13"/>
    <circle cx="66" cy="66" r="54" fill="url(#h{{ $u }})"/>
    <g class="gi3-art__block">
    @switch($slug)
        @case('e-kyc')
            {{-- identity card + verification shield --}}
            <rect x="16" y="40" width="82" height="56" rx="10" style="fill: var(--a2)" transform="translate(0 6)"/>
            <rect x="16" y="40" width="82" height="56" rx="10" fill="url(#w{{ $u }})" stroke="#fff" stroke-width="2"/>
            <circle cx="40" cy="62" r="11" fill="url(#f{{ $u }})"/>
            <path d="M24 90c1-10 8-14 16-14s15 4 16 14z" fill="url(#f{{ $u }})"/>
            <rect x="62" y="54" width="28" height="6" rx="3" style="fill: var(--a)" opacity=".6"/>
            <rect x="62" y="67" width="22" height="6" rx="3" style="fill: var(--a)" opacity=".35"/>
            <rect x="62" y="80" width="26" height="6" rx="3" style="fill: var(--a)" opacity=".2"/>
            <path d="M92 58l22 8v18c0 14-10 22-22 27-12-5-22-13-22-27V66z" style="fill: var(--a2)" transform="translate(0 4)"/>
            <path d="M92 58l22 8v18c0 14-10 22-22 27-12-5-22-13-22-27V66z" fill="url(#f{{ $u }})"/>
            <path d="M92 58l22 8v18c0 14-10 22-22 27-12-5-22-13-22-27V66z" fill="url(#g{{ $u }})"/>
            <path d="m82 88 7 7 13-15" fill="none" stroke="#fff" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
            @break
        @case('template-editor')
            {{-- document with folded corner + pencil --}}
            <path d="M32 26h46l22 22v62a6 6 0 0 1-6 6H32a6 6 0 0 1-6-6V32a6 6 0 0 1 6-6z" style="fill: var(--a2)" transform="translate(0 6)"/>
            <path d="M32 26h46l22 22v62a6 6 0 0 1-6 6H32a6 6 0 0 1-6-6V32a6 6 0 0 1 6-6z" fill="url(#w{{ $u }})" stroke="#fff" stroke-width="2"/>
            <path d="M78 26v16a6 6 0 0 0 6 6h16z" style="fill: var(--a)" opacity=".5"/>
            <rect x="38" y="60" width="44" height="6" rx="3" style="fill: var(--a)" opacity=".55"/>
            <rect x="38" y="74" width="34" height="6" rx="3" style="fill: var(--a)" opacity=".35"/>
            <rect x="38" y="88" width="26" height="6" rx="3" style="fill: var(--a)" opacity=".2"/>
            <g transform="translate(76 66) rotate(40)"><rect x="0" y="0" width="14" height="48" rx="4" fill="url(#y{{ $u }})"/><rect x="0" y="0" width="14" height="48" rx="4" fill="url(#g{{ $u }})"/><rect x="0" y="-9" width="14" height="10" rx="4" fill="#f58aa7"/><path d="M0 48l7 14 7-14z" fill="#f3d6b8"/><path d="M4 58l3 5 3-5z" style="fill: var(--a2)"/></g>
            @break
        @case('gamification')
            {{-- trophy --}}
            <rect x="46" y="100" width="40" height="12" rx="5" style="fill: var(--a2)"/>
            <rect x="56" y="86" width="20" height="16" rx="3" fill="url(#y{{ $u }})"/>
            <path d="M40 24h52v28c0 16-11 28-26 28S40 68 40 52z" fill="#d98a10" transform="translate(0 5)"/>
            <path d="M40 24h52v28c0 16-11 28-26 28S40 68 40 52z" fill="url(#y{{ $u }})"/>
            <path d="M40 24h52v28c0 16-11 28-26 28S40 68 40 52z" fill="url(#g{{ $u }})"/>
            <path d="M40 34H26c-2 18 6 28 18 30M92 34h14c2 18-6 28-18 30" fill="none" stroke="#f0a21c" stroke-width="7" stroke-linecap="round"/>
            <path d="m66 38 4.6 9.3 10.3 1.5-7.5 7.2 1.8 10.2L66 61.3l-9.2 4.9 1.8-10.2-7.5-7.2 10.3-1.5z" fill="#fff" opacity=".92"/>
            @break
        @case('e-invoice')
            {{-- envelope with an invoice sheet --}}
            <rect x="22" y="48" width="88" height="58" rx="10" style="fill: var(--a2)" transform="translate(0 6)"/>
            <rect x="32" y="26" width="68" height="58" rx="7" fill="url(#w{{ $u }})" stroke="#fff" stroke-width="2"/>
            <rect x="40" y="36" width="30" height="6" rx="3" style="fill: var(--a)" opacity=".7"/>
            <rect x="40" y="48" width="52" height="5" rx="2.5" style="fill: var(--a)" opacity=".35"/>
            <rect x="40" y="58" width="52" height="5" rx="2.5" style="fill: var(--a)" opacity=".35"/>
            <rect x="72" y="68" width="20" height="7" rx="3.5" style="fill: var(--a2)" opacity=".8"/>
            <path d="M22 58a10 10 0 0 1 10-10h68a10 10 0 0 1 10 10v38a10 10 0 0 1-10 10H32a10 10 0 0 1-10-10z" fill="url(#f{{ $u }})"/>
            <path d="M22 58a10 10 0 0 1 10-10h68a10 10 0 0 1 10 10v38a10 10 0 0 1-10 10H32a10 10 0 0 1-10-10z" fill="url(#g{{ $u }})"/>
            <path d="M24 56l42 28 42-28" fill="none" stroke="#fff" stroke-opacity=".7" stroke-width="3" stroke-linecap="round"/>
            <circle cx="104" cy="42" r="13" fill="#2fbf8a" stroke="#fff" stroke-width="3"/>
            <path d="m98 42 4 4 8-9" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
            @break
        @case('ezopt')
            {{-- two gears --}}
            <g transform="translate(52 66)">
                <circle r="30" fill="none" style="stroke: var(--a2)" stroke-width="12" stroke-dasharray="9 7.4" transform="translate(0 5)"/>
                <circle r="30" fill="none" style="stroke: var(--a)" stroke-width="12" stroke-dasharray="9 7.4"/>
                <circle r="25" fill="url(#f{{ $u }})"/>
                <circle r="25" fill="url(#g{{ $u }})"/>
                <circle r="10" fill="#fff" opacity=".95"/>
                <circle r="5" style="fill: var(--a2)"/>
            </g>
            <g transform="translate(96 92)">
                <circle r="17" fill="none" style="stroke: var(--a2)" stroke-width="8" stroke-dasharray="6 5.4" transform="translate(0 4)"/>
                <circle r="17" fill="none" stop-color="#fff" stroke="#fff" stroke-width="8" stroke-dasharray="6 5.4"/>
                <circle r="14" fill="#fff"/>
                <circle r="5" style="fill: var(--a)"/>
            </g>
            @break
        @case('mydata')
            {{-- database with a user badge --}}
            <ellipse cx="62" cy="96" rx="36" ry="12" style="fill: var(--a2)"/>
            <rect x="26" y="64" width="72" height="32" style="fill: var(--a2)"/>
            <ellipse cx="62" cy="64" rx="36" ry="12" style="fill: var(--a)"/>
            <ellipse cx="62" cy="66" rx="36" ry="12" fill="none" stroke="#fff" stroke-opacity=".5" stroke-width="2"/>
            <rect x="26" y="40" width="72" height="30" fill="url(#f{{ $u }})"/>
            <ellipse cx="62" cy="70" rx="36" ry="12" fill="url(#f{{ $u }})"/>
            <ellipse cx="62" cy="40" rx="36" ry="12" fill="#fff" opacity=".92"/>
            <ellipse cx="62" cy="40" rx="36" ry="12" fill="url(#g{{ $u }})"/>
            <ellipse cx="62" cy="40" rx="24" ry="7" style="fill: var(--a)" opacity=".28"/>
            <circle cx="94" cy="92" r="19" fill="#fff" stroke="#fff" stroke-width="3"/>
            <circle cx="94" cy="86" r="7" fill="url(#f{{ $u }})"/>
            <path d="M82 104c1-8 6-11 12-11s11 3 12 11z" fill="url(#f{{ $u }})"/>
            @break
    @endswitch
    </g>
    <circle class="gi3-art__orb" cx="112" cy="26" r="6" fill="#fff" style="stroke: var(--a)" stroke-width="2"/>
    <path class="gi3-art__orb gi3-art__orb--3" d="M16 28l2.4 5 5 2.4-5 2.4-2.4 5-2.4-5-5-2.4 5-2.4z" fill="#fff" style="stroke: var(--a)" stroke-width="1.2"/>
</svg>
