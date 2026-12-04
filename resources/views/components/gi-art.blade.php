@props(['icon' => 'spark'])
{{-- Small 3D-style illustration for a topic card: glossy block with the topic icon, floating shapes and a soft floor shadow.
     Colours come from the CSS variables --a (accent), --a2 (darker accent) and --p (pale) set on the card. --}}
@php($uid = 'ga'.substr(md5(uniqid('', true)), 0, 6))
<svg class="gi3-art" viewBox="0 0 132 132" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
    <defs>
        <radialGradient id="h{{ $uid }}" cx=".5" cy=".45" r=".6"><stop offset="0" style="stop-color: var(--a); stop-opacity: .3"/><stop offset="1" style="stop-color: var(--a); stop-opacity: 0"/></radialGradient>
        <linearGradient id="f{{ $uid }}" x1="0" y1="0" x2="1" y2="1"><stop offset="0" style="stop-color: var(--a)"/><stop offset="1" style="stop-color: var(--a2)"/></linearGradient>
        <linearGradient id="g{{ $uid }}" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#fff" stop-opacity=".55"/><stop offset=".55" stop-color="#fff" stop-opacity="0"/></linearGradient>
    </defs>
    <ellipse cx="66" cy="116" rx="42" ry="7" fill="#0a2853" opacity=".13"/>
    <circle cx="66" cy="66" r="54" fill="url(#h{{ $uid }})"/>
    <ellipse cx="66" cy="110" rx="46" ry="10" fill="none" style="stroke: var(--a)" stroke-width="1.5" opacity=".35"/>
    <g class="gi3-art__block">
        <rect x="30" y="44" width="72" height="68" rx="20" style="fill: var(--a2)"/>
        <rect x="30" y="36" width="72" height="68" rx="20" fill="url(#f{{ $uid }})"/>
        <rect x="30" y="36" width="72" height="68" rx="20" fill="url(#g{{ $uid }})"/>
        <rect x="35" y="41" width="62" height="58" rx="16" fill="none" stroke="#fff" stroke-opacity=".28" stroke-width="1.5"/>
        <g transform="translate(45.6 51.6) scale(1.7)" fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="filter: drop-shadow(0 1.5px 1px rgba(0,0,0,.25))">{!! config('ace.icons')[$icon] ?? '' !!}</g>
    </g>
    <circle class="gi3-art__orb" cx="108" cy="30" r="7" fill="#fff" style="stroke: var(--a)" stroke-width="2"/>
    <rect class="gi3-art__orb gi3-art__orb--2" x="14" y="34" width="11" height="11" rx="3" transform="rotate(20 19 40)" style="fill: var(--a)" opacity=".55"/>
    <path class="gi3-art__orb gi3-art__orb--3" d="M112 70l2.6 5.4 5.4 2.6-5.4 2.6-2.6 5.4-2.6-5.4-5.4-2.6 5.4-2.6z" fill="#fff" style="stroke: var(--a)" stroke-width="1.2"/>
</svg>
