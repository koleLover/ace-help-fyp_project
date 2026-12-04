@props(['role' => 'firm', 'accent' => '#1257b6'])
{{-- 3D-style hero illustration for one role: a platform, one role-specific object and a floating ID card. --}}
@php
    $u = 'rh'.substr(md5(uniqid('', true)), 0, 6);
    $dark = "color-mix(in srgb, {$accent} 62%, #000)";
    $mid = "color-mix(in srgb, {$accent} 82%, #000)";
    $light = "color-mix(in srgb, {$accent} 28%, #fff)";
    // isometric box: centre-x, y of the top-face centre, half width, half depth, height, fills for top / left / right
    $box = function ($cx, $cy, $a, $b, $h, $t, $l, $r) {
        $p = fn (...$pts) => implode(' ', array_map(fn ($q) => $q[0].','.$q[1], $pts));
        return '<polygon points="'.$p([$cx - $a, $cy], [$cx, $cy + $b], [$cx, $cy + $b + $h], [$cx - $a, $cy + $h]).'" style="fill: '.$l.'"/>'
            .'<polygon points="'.$p([$cx, $cy + $b], [$cx + $a, $cy], [$cx + $a, $cy + $h], [$cx, $cy + $b + $h]).'" style="fill: '.$r.'"/>'
            .'<polygon points="'.$p([$cx - $a, $cy], [$cx, $cy - $b], [$cx + $a, $cy], [$cx, $cy + $b]).'" style="fill: '.$t.'"/>';
    };
@endphp
<svg class="gi-hero-art role-art" viewBox="0 0 580 380" role="img" aria-label="{{ $role }} illustration" xmlns="http://www.w3.org/2000/svg">
    <defs>
        <radialGradient id="h{{ $u }}" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#ffffff" stop-opacity=".95"/><stop offset="1" stop-color="#8fbcf8" stop-opacity="0"/></radialGradient>
        <linearGradient id="g{{ $u }}" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ffffff" stop-opacity=".97"/><stop offset="1" stop-color="#c7dcfa" stop-opacity=".88"/></linearGradient>
        <filter id="s{{ $u }}" x="-30%" y="-30%" width="160%" height="170%"><feDropShadow dx="0" dy="14" stdDeviation="11" flood-color="#0a2853" flood-opacity=".26"/></filter>
    </defs>

    <ellipse cx="290" cy="215" rx="280" ry="160" fill="url(#h{{ $u }})"/>
    <ellipse cx="290" cy="300" rx="262" ry="54" fill="none" stroke="#fff" stroke-opacity=".9" stroke-width="3"/>

    {{-- platform --}}
    <g filter="url(#s{{ $u }})">
        {!! $box(290, 290, 190, 70, 22, '#ffffff', '#cfe0f8', '#a9c6ee') !!}
    </g>

    {{-- role object --}}
    <g class="ha-par" data-depth="6"><g class="ha-float" style="--d:-1s"><g filter="url(#s{{ $u }})">
    @switch($role)
        @case('firm')
            <g fill="#fff">
                <circle cx="168" cy="268" r="20" style="fill: #3fb97e"/><rect x="165" y="274" width="6" height="20" rx="2" fill="#8a6a4a"/>
                <circle cx="420" cy="272" r="17" style="fill: #3fb97e"/><rect x="417" y="278" width="6" height="18" rx="2" fill="#8a6a4a"/>
            </g>
            {!! $box(222, 238, 40, 20, 54, $light, $light, '#bcd6f7') !!}
            {!! $box(300, 126, 56, 28, 150, '#ffffff', $mid, $dark) !!}
            <g transform="translate(244 126) skewY(26.565)" style="fill: #dbe8fb" opacity=".95">
                @for ($r = 0; $r < 6; $r++) @for ($c = 0; $c < 3; $c++) <rect x="{{ 8 + $c * 15 }}" y="{{ 14 + $r * 21 }}" width="10" height="13" rx="2"/> @endfor @endfor
            </g>
            <g transform="translate(300 154) skewY(-26.565)" style="fill: #8fbcf8" opacity=".95">
                @for ($r = 0; $r < 6; $r++) @for ($c = 0; $c < 3; $c++) <rect x="{{ 8 + $c * 15 }}" y="{{ 14 + $r * 21 }}" width="10" height="13" rx="2"/> @endfor @endfor
            </g>
            @break
        @case('cosec')
            {!! $box(290, 214, 84, 42, 22, '#ffffff', '#d8e6fa', '#b4cdf0') !!}
            {!! $box(290, 188, 76, 38, 22, $light, $mid, $dark) !!}
            {!! $box(290, 162, 68, 34, 22, '#ffffff', '#d8e6fa', '#b4cdf0') !!}
            <g stroke="#9fc2f2" stroke-width="3.4" stroke-linecap="round" transform="translate(290 156) skewY(26.565) translate(-52 -6)"><path d="M0 18h46"/><path d="M0 28h34"/></g>
            <circle cx="326" cy="146" r="22" style="fill: {{ $accent }}" stroke="#fff" stroke-width="4"/>
            <path d="m316 146 7 7 13-14" fill="none" stroke="#fff" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
            @break
        @case('assistant')
            {!! $box(290, 252, 96, 40, 10, '#e6eefb', '#c0d3f1', '#9db9e4') !!}
            <g transform="translate(206 112) skewY(-8)">
                <rect width="170" height="118" rx="12" style="fill: {{ $dark }}"/>
                <rect x="8" y="8" width="154" height="102" rx="7" style="fill: {{ $light }}"/>
                <rect x="20" y="22" width="70" height="9" rx="4.5" style="fill: {{ $accent }}"/>
                <rect x="20" y="40" width="112" height="8" rx="4" style="fill: {{ $accent }}" opacity=".45"/>
                <rect x="20" y="56" width="96" height="8" rx="4" style="fill: {{ $accent }}" opacity=".3"/>
                <rect x="20" y="78" width="30" height="20" rx="5" style="fill: {{ $accent }}"/>
                <rect x="58" y="78" width="30" height="20" rx="5" style="fill: {{ $accent }}" opacity=".6"/>
            </g>
            <g transform="translate(420 232) rotate(-6)"><rect width="52" height="64" rx="8" fill="#fff"/><rect x="9" y="14" width="30" height="5" rx="2.5" style="fill: {{ $accent }}" opacity=".6"/><rect x="9" y="26" width="24" height="5" rx="2.5" style="fill: {{ $accent }}" opacity=".35"/><rect x="9" y="38" width="28" height="5" rx="2.5" style="fill: {{ $accent }}" opacity=".35"/></g>
            @break
        @case('director')
            {!! $box(290, 258, 30, 14, 14, '#e6eefb', '#c0d3f1', '#9db9e4') !!}
            <g transform="translate(190 96) skewY(-6)">
                <rect width="200" height="146" rx="14" style="fill: {{ $dark }}"/>
                <rect x="8" y="8" width="184" height="130" rx="9" fill="#fff"/>
                <rect x="24" y="86" width="22" height="38" rx="5" style="fill: {{ $accent }}" opacity=".45"/>
                <rect x="58" y="62" width="22" height="62" rx="5" style="fill: {{ $accent }}" opacity=".7"/>
                <rect x="92" y="42" width="22" height="82" rx="5" style="fill: {{ $accent }}"/>
                <rect x="126" y="70" width="22" height="54" rx="5" style="fill: {{ $accent }}" opacity=".55"/>
                <circle cx="168" cy="40" r="16" fill="#2fbf8a"/><path d="m160 40 5.5 5.5 11-12" fill="none" stroke="#fff" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                <rect x="24" y="24" width="56" height="8" rx="4" style="fill: {{ $accent }}" opacity=".35"/>
            </g>
            @break
        @default
            {{-- default: briefcase with an invoice --}}
            <g transform="translate(396 196) rotate(8)"><rect width="64" height="86" rx="8" fill="#fff"/><rect x="10" y="14" width="30" height="6" rx="3" style="fill: {{ $accent }}"/><rect x="10" y="28" width="44" height="5" rx="2.5" style="fill: {{ $accent }}" opacity=".4"/><rect x="10" y="40" width="44" height="5" rx="2.5" style="fill: {{ $accent }}" opacity=".4"/><rect x="30" y="62" width="24" height="9" rx="4.5" style="fill: {{ $accent }}"/></g>
            <path d="M262 160c0-14 8-22 22-22h22c14 0 22 8 22 22" fill="none" style="stroke: {{ $dark }}" stroke-width="12" stroke-linecap="round"/>
            {!! $box(290, 190, 92, 46, 70, $light, $mid, $dark) !!}
            <rect x="274" y="240" width="32" height="24" rx="5" fill="#fff" opacity=".9"/>
    @endswitch
    </g></g></g>

    {{-- floating ID card with a tick, like a verified profile --}}
    <g class="ha-par" data-depth="16"><g class="ha-float" style="--d:-2.4s"><g filter="url(#s{{ $u }})" transform="translate(414 52) skewY(8)">
        <rect width="132" height="92" rx="16" fill="url(#g{{ $u }})" stroke="#fff" stroke-width="2.5"/>
        <circle cx="36" cy="34" r="12" style="fill: {{ $accent }}"/><path d="M16 66c1-12 9-17 20-17s19 5 20 17z" style="fill: {{ $accent }}"/>
        <rect x="68" y="26" width="48" height="8" rx="4" style="fill: {{ $accent }}" opacity=".55"/><rect x="68" y="44" width="36" height="8" rx="4" style="fill: {{ $accent }}" opacity=".3"/>
        <circle cx="112" cy="74" r="14" fill="#2f7be8" stroke="#fff" stroke-width="3"/><path d="m105 74 5 5 9-10" fill="none" stroke="#fff" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"/>
    </g></g></g>

    <g fill="#fff" opacity=".95"><path d="M110 70l3 7 7 3-7 3-3 7-3-7-7-3 7-3z"/><path d="M530 250l2.4 5.6 5.6 2.4-5.6 2.4-2.4 5.6-2.4-5.6-5.6-2.4 5.6-2.4z"/></g>
</svg>
