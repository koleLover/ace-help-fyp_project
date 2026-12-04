@props(['slug' => 'e-kyc'])
{{-- Big hero illustration for one module page: the module's 3D object plus glow rings and a few floating elements. --}}
@php($u = 'mh'.substr(md5(uniqid('', true)), 0, 6))
<svg class="mh-art" viewBox="0 0 440 290" role="img" aria-label="{{ $slug }} illustration" xmlns="http://www.w3.org/2000/svg">
    <defs>
        <radialGradient id="g{{ $u }}" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#ffffff" stop-opacity=".5"/><stop offset="1" stop-color="#ffffff" stop-opacity="0"/></radialGradient>
        <linearGradient id="p{{ $u }}" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ffffff" stop-opacity=".92"/><stop offset="1" stop-color="#d6e6fb" stop-opacity=".7"/></linearGradient>
        <filter id="s{{ $u }}" x="-30%" y="-30%" width="160%" height="170%"><feDropShadow dx="0" dy="12" stdDeviation="10" flood-color="#000" flood-opacity=".28"/></filter>
    </defs>

    <ellipse cx="220" cy="150" rx="210" ry="130" fill="url(#g{{ $u }})"/>
    <g class="mh-art__rings" fill="none" stroke="#fff">
        <ellipse cx="220" cy="214" rx="196" ry="44" stroke-opacity=".75" stroke-width="3" transform="rotate(-8 220 214)"/>
        <ellipse cx="220" cy="214" rx="176" ry="36" stroke-opacity=".4" stroke-width="2" transform="rotate(-8 220 214)"/>
    </g>
    <g fill="#fff" opacity=".55"><rect x="62" y="60" width="14" height="14" rx="3" transform="rotate(18 69 67)"/><rect x="372" y="44" width="12" height="12" rx="3" transform="rotate(-14 378 50)"/><rect x="392" y="196" width="10" height="10" rx="2.5"/></g>
    <g fill="#fff" opacity=".9"><path d="M96 200l3 7 7 3-7 3-3 7-3-7-7-3 7-3z"/><path d="M356 120l2.6 6 6 2.6-6 2.6-2.6 6-2.6-6-6-2.6 6-2.6z"/></g>

    @switch($slug)
        @case('e-kyc')
            <g class="ha-float" style="--d:-1.4s"><g filter="url(#s{{ $u }})" transform="translate(60 74) rotate(-8)"><rect width="116" height="78" rx="14" fill="url(#p{{ $u }})" stroke="#fff" stroke-width="2"/><circle cx="34" cy="34" r="12" style="fill: var(--a)"/><path d="M14 66c1-12 9-17 20-17s19 5 20 17z" style="fill: var(--a)"/><rect x="62" y="26" width="40" height="8" rx="4" style="fill: var(--a)" opacity=".5"/><rect x="62" y="44" width="30" height="8" rx="4" style="fill: var(--a)" opacity=".3"/></g></g>
            @break
        @case('template-editor')
            <g class="ha-float" style="--d:-1.4s"><g filter="url(#s{{ $u }})" transform="translate(54 90) rotate(-10)"><rect width="104" height="70" rx="14" fill="url(#p{{ $u }})" stroke="#fff" stroke-width="2"/><rect x="14" y="16" width="52" height="8" rx="4" style="fill: var(--a)" opacity=".6"/><rect x="14" y="32" width="76" height="8" rx="4" style="fill: var(--a)" opacity=".35"/><rect x="14" y="48" width="40" height="8" rx="4" style="fill: var(--a)" opacity=".25"/></g></g>
            @break
        @case('gamification')
            <g class="ha-float" style="--d:-1.1s" filter="url(#s{{ $u }})">
                <circle cx="86" cy="190" r="26" fill="#f0a21c"/><circle cx="86" cy="186" r="26" fill="#ffd45a"/><path d="m86 172 4.6 9.3 10.2 1.5-7.4 7.2 1.8 10.2L86 195.3l-9.2 4.9 1.8-10.2-7.4-7.2 10.2-1.5z" fill="#fff" opacity=".95"/>
            </g>
            <g class="ha-float" style="--d:-2.5s" filter="url(#s{{ $u }})">
                <g transform="translate(330 150) rotate(12)"><rect width="76" height="46" rx="20" fill="#9fd0ff"/><rect x="0" y="-4" width="76" height="46" rx="20" fill="#bfe0ff"/><rect x="16" y="14" width="22" height="7" rx="3.5" fill="#2f7be8"/><rect x="23.5" y="6.5" width="7" height="22" rx="3.5" fill="#2f7be8"/><circle cx="54" cy="12" r="5" fill="#2f7be8"/><circle cx="62" cy="22" r="5" fill="#2f7be8"/></g>
            </g>
            @break
        @case('e-invoice')
            <g class="ha-float" style="--d:-1.4s"><g filter="url(#s{{ $u }})" transform="translate(300 60) rotate(10)"><rect width="96" height="116" rx="12" fill="url(#p{{ $u }})" stroke="#fff" stroke-width="2"/><text x="14" y="28" font-family="'Open Sans', sans-serif" font-size="14" font-weight="800" style="fill: var(--a2)">INVOICE</text><rect x="14" y="40" width="68" height="7" rx="3.5" style="fill: var(--a)" opacity=".5"/><rect x="14" y="54" width="54" height="7" rx="3.5" style="fill: var(--a)" opacity=".3"/><circle cx="68" cy="92" r="16" fill="#2fbf8a"/><path d="m60 92 6 6 11-12" fill="none" stroke="#fff" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></g></g>
            @break
        @case('ezopt')
            <g class="ha-float" style="--d:-1.4s" filter="url(#s{{ $u }})">
                <rect x="300" y="52" width="86" height="40" rx="11" fill="url(#p{{ $u }})" stroke="#fff" stroke-width="2"/>
                <rect x="340" y="120" width="76" height="38" rx="11" fill="url(#p{{ $u }})" stroke="#fff" stroke-width="2"/>
                <rect x="276" y="168" width="70" height="36" rx="11" fill="url(#p{{ $u }})" stroke="#fff" stroke-width="2"/>
                <path d="M343 92v28M378 158v-8M343 158v10" stroke="#fff" stroke-opacity=".85" stroke-width="3" stroke-linecap="round" fill="none"/>
            </g>
            @break
        @case('mydata')
            <g class="ha-float" style="--d:-1.4s"><g filter="url(#s{{ $u }})" transform="translate(318 58)"><path d="M48 0l44 16v36c0 28-20 44-44 54-24-10-44-26-44-54V16z" fill="#2f7be8"/><path d="M48 0l44 16v36c0 28-20 44-44 54-24-10-44-26-44-54V16z" fill="#fff" opacity=".18"/><path d="m28 52 14 14 28-30" fill="none" stroke="#fff" stroke-width="8" stroke-linecap="round" stroke-linejoin="round"/></g></g>
            @break
    @endswitch

    {{-- the module's own 3D object, in the middle --}}
    <g class="ha-float" style="--d:-0.4s">
        <x-mod-art :slug="$slug" x="116" y="6" width="226" height="226" />
    </g>
</svg>
