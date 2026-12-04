{{-- Hero illustration for the Modules page: one digital platform panel carrying the six module icons --}}
@php
    $tiles = [
        ['shield', '#3b8cf0', '#1c5fc4'], ['clipboard', '#8b6cf6', '#5b3fd1'], ['spark', '#ffb02e', '#e0861a'],
        ['document', '#22b8cf', '#0f8aa0'], ['layers', '#ff9a4d', '#e0701f'], ['folder', '#2fbf8a', '#158a62'],
    ];
@endphp
<svg class="gi-hero-art" viewBox="0 0 520 360" role="img" aria-label="ACE modules on one digital platform" xmlns="http://www.w3.org/2000/svg">
    <defs>
        <linearGradient id="mh-glass" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ffffff" stop-opacity=".97"/><stop offset="1" stop-color="#c7dcfa" stop-opacity=".85"/></linearGradient>
        <radialGradient id="mh-halo" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#ffffff" stop-opacity=".85"/><stop offset="1" stop-color="#8fbcf8" stop-opacity="0"/></radialGradient>
        <filter id="mh-shadow" x="-30%" y="-30%" width="160%" height="170%"><feDropShadow dx="0" dy="14" stdDeviation="11" flood-color="#0a2853" flood-opacity=".28"/></filter>
        @foreach ($tiles as $i => $t)
            <linearGradient id="mh-t{{ $i }}" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="{{ $t[1] }}"/><stop offset="1" stop-color="{{ $t[2] }}"/></linearGradient>
        @endforeach
    </defs>

    <ellipse cx="260" cy="190" rx="250" ry="150" fill="url(#mh-halo)"/>

    {{-- platform base --}}
    <g filter="url(#mh-shadow)">
        <ellipse cx="260" cy="306" rx="196" ry="42" fill="#2f7be8"/>
        <ellipse cx="260" cy="296" rx="196" ry="42" fill="#4b97f5"/>
        <ellipse cx="260" cy="288" rx="172" ry="34" fill="#fff"/>
    </g>

    {{-- dashboard panel with six module tiles --}}
    <g class="ha-par" data-depth="10">
        <g class="ha-float" style="--d:-1s"><g filter="url(#mh-shadow)" transform="translate(112 44) skewY(-4)">
            <rect width="296" height="204" rx="24" fill="url(#mh-glass)" stroke="#fff" stroke-width="2.5"/>
            <circle cx="24" cy="22" r="4.5" fill="#8fbcf8"/><circle cx="40" cy="22" r="4.5" fill="#bcd6f7"/><circle cx="56" cy="22" r="4.5" fill="#dbe8fb"/>
            @foreach ($tiles as $i => $t)
                @php($x = 20 + ($i % 3) * 92)
                @php($y = 42 + intdiv($i, 3) * 76)
                <g class="ha-float" style="--d:{{ -0.5 * $i }}s">
                    <rect x="{{ $x }}" y="{{ $y + 5 }}" width="76" height="64" rx="16" fill="{{ $t[2] }}"/>
                    <rect x="{{ $x }}" y="{{ $y }}" width="76" height="64" rx="16" fill="url(#mh-t{{ $i }})"/>
                    <rect x="{{ $x + 4 }}" y="{{ $y + 3 }}" width="68" height="28" rx="12" fill="#fff" opacity=".22"/>
                    <g transform="translate({{ $x + 38 - 17 }} {{ $y + 32 - 17 }}) scale(1.42)" fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! config('ace.icons')[$t[0]] ?? '' !!}</g>
                </g>
            @endforeach
        </g></g>
    </g>

    <g fill="#fff" opacity=".95">
        <path d="M70 70l3 7 7 3-7 3-3 7-3-7-7-3 7-3z"/><path d="M468 120l2.4 5.6 5.6 2.4-5.6 2.4-2.4 5.6-2.4-5.6-5.6-2.4 5.6-2.4z"/>
    </g>
</svg>
