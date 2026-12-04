@props(['role', 'compact' => false])
@php
    $data = collect(config('ace.roles'))->firstWhere('slug', $role) ?? config('ace.roles')[0];
    $isCosec = $role === 'cosec';
    $isAssistant = $role === 'assistant';
    $isDirector = $role === 'director';
    $accent = $data['accent'];
    $pale = $data['pale'];
    $hair = $isCosec
        ? 'M168 102c2-35 19-56 45-56 28 0 46 21 43 62-12-4-20-17-24-31-14 16-38 25-64 25Z'
        : ($isDirector
            ? 'M168 100c2-36 18-54 45-54 30 0 47 22 44 60-17-5-27-18-32-32-13 14-32 23-57 26Z'
            : 'M170 99c3-34 19-51 43-51 28 0 44 19 43 55-14-3-25-14-30-28-12 13-31 21-56 24Z');
    $hairColor = $isAssistant ? '#243b62' : ($isCosec ? '#49354f' : '#173052');
    $deskItemX = $isAssistant ? 96 : 270;
    $deskLines = $isAssistant ? 'M108 218h40M108 228h32M108 238h36' : 'M282 218h40M282 228h30M282 238h34';
    $arms = $isAssistant ? 'M133 199c-13 12-22 30-26 55M288 197c10 17 13 35 15 55' : 'M132 200c-10 17-14 34-15 52M289 198c12 15 18 34 20 54';
    $uid = 'pz'.substr(md5(uniqid('', true)), 0, 6);
@endphp
<svg class="person-illustration {{ $compact ? 'person-illustration--compact' : '' }}" viewBox="0 0 420 360" role="img" aria-label="Professional {{ $data['name'] }} illustration">
    <defs>
        <radialGradient id="bg{{ $uid }}" cx=".35" cy=".25" r=".85"><stop offset="0" stop-color="#ffffff"/><stop offset=".55" stop-color="{{ $pale }}"/><stop offset="1" stop-color="{{ $accent }}" stop-opacity=".28"/></radialGradient>
        <radialGradient id="face{{ $uid }}" cx=".35" cy=".3" r=".8"><stop offset="0" stop-color="#ffd2b8"/><stop offset=".6" stop-color="#efb394"/><stop offset="1" stop-color="#c98b6c"/></radialGradient>
        <linearGradient id="body{{ $uid }}" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ffffff" stop-opacity=".38"/><stop offset=".45" stop-color="#ffffff" stop-opacity="0"/><stop offset="1" stop-color="#000000" stop-opacity=".34"/></linearGradient>
        <linearGradient id="desk{{ $uid }}" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#2b5e9a"/><stop offset="1" stop-color="#0f2f57"/></linearGradient>
        <linearGradient id="hair{{ $uid }}" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ffffff" stop-opacity=".28"/><stop offset=".5" stop-color="#ffffff" stop-opacity="0"/><stop offset="1" stop-color="#000000" stop-opacity=".3"/></linearGradient>
        <filter id="sh{{ $uid }}" x="-20%" y="-20%" width="140%" height="150%"><feDropShadow dx="0" dy="14" stdDeviation="9" flood-color="#0a2853" flood-opacity=".28"/></filter>
    </defs>
    <ellipse cx="210" cy="330" rx="156" ry="18" fill="#0e376e" opacity=".08" />
    <circle cx="210" cy="170" r="143" fill="url(#bg{{ $uid }})" />
    <g class="pp-3d" filter="url(#sh{{ $uid }})">
    <circle cx="314" cy="68" r="28" fill="{{ $accent }}" opacity=".12" />
    <circle cx="82" cy="218" r="18" fill="{{ $accent }}" opacity=".15" />
    <rect x="64" y="262" width="292" height="13" rx="6.5" fill="url(#desk{{ $uid }})" />
    <rect x="70" y="263" width="280" height="3" rx="1.5" fill="#ffffff" opacity=".35" />
    <path d="M91 275h238l-16 56H108z" fill="#cfe0f5" />
    <path d="M123 275h174l-8 56H131z" fill="#e8f1fb" />
    <rect x="{{ $deskItemX }}" y="204" width="66" height="49" rx="6" fill="#fff" />
    <path d="{{ $deskLines }}" stroke="{{ $accent }}" stroke-width="4" stroke-linecap="round" opacity=".55" />
    <circle cx="211" cy="103" r="42" fill="url(#face{{ $uid }})" />
    <circle cx="190" cy="118" r="7" fill="#ff9a8a" opacity=".35" />
    <circle cx="232" cy="118" r="7" fill="#ff9a8a" opacity=".35" />
    <path d="{{ $hair }}" fill="{{ $hairColor }}" />
    <path d="{{ $hair }}" fill="url(#hair{{ $uid }})" />
    @if ($isDirector)
        <path d="M174 99c3 37 9 55 37 55 25 0 37-20 39-52" fill="none" stroke="#173052" stroke-width="5" />
    @endif
    <circle cx="196" cy="108" r="2.8" fill="#173052" />
    <circle cx="226" cy="108" r="2.8" fill="#173052" />
    <path d="M202 126c6 5 13 5 19 0" fill="none" stroke="#b36555" stroke-width="3" stroke-linecap="round" />
    <path d="M180 150c19 13 43 13 62 0 36 15 55 50 56 112H124c2-61 20-97 56-112Z" fill="{{ $accent }}" />
    <path d="M180 150c19 13 43 13 62 0 36 15 55 50 56 112H124c2-61 20-97 56-112Z" fill="url(#body{{ $uid }})" />
    <path d="m188 153 23 28 23-28 9 109h-64z" fill="#fff" opacity=".95" />
    <path d="m196 162 15 19 15-19-7 44h-16z" fill="{{ $isDirector ? '#ef9a46' : '#164d91' }}" />
    <path d="{{ $arms }}" stroke="#efb394" stroke-width="18" stroke-linecap="round" />
    @if ($isCosec)
        <rect x="289" y="184" width="54" height="69" rx="6" fill="#f7fbff" stroke="{{ $accent }}" stroke-width="4" />
        <path d="M300 201h31M300 212h31M300 223h22" stroke="{{ $accent }}" stroke-width="3" stroke-linecap="round" />
    @endif
    @if ($role === 'firm')
        <circle cx="313" cy="189" r="25" fill="#fff" />
        <circle cx="313" cy="181" r="7" fill="{{ $accent }}" opacity=".7" />
        <path d="M300 205c2-10 24-10 26 0" fill="{{ $accent }}" opacity=".7" />
    @endif
    @if ($isDirector)
        <g>
            <rect x="70" y="193" width="70" height="59" rx="8" fill="#fff" />
            <path d="M86 209h38M86 220h29M86 231h35" stroke="{{ $accent }}" stroke-width="4" stroke-linecap="round" opacity=".6" />
            <circle cx="132" cy="193" r="13" fill="#2ca86b" />
            <path d="m126 193 4 4 7-8" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
        </g>
    @endif
    @if ($isAssistant)
        <g>
            <rect x="271" y="212" width="73" height="41" rx="7" fill="#173052" />
            <rect x="278" y="219" width="59" height="27" rx="3" fill="#dff5f3" />
            <path d="M292 253h31" stroke="#173052" stroke-width="6" stroke-linecap="round" />
        </g>
    @endif
    </g>
</svg>
