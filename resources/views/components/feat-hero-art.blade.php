{{-- Hero illustration for "What ACE can do": a large document with a verified tick inside a glowing ring, plus floating profile, shield and chart tiles --}}
@php($u = 'fh'.substr(md5(uniqid('', true)), 0, 6))
<svg class="gi-hero-art ft-hero-art" viewBox="0 0 520 330" role="img" aria-label="Documents, verification and security" xmlns="http://www.w3.org/2000/svg">
    <defs>
        <linearGradient id="d{{ $u }}" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ffffff"/><stop offset="1" stop-color="#d4e4fb"/></linearGradient>
        <linearGradient id="b{{ $u }}" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#4b97f5"/><stop offset="1" stop-color="#1257b6"/></linearGradient>
        <radialGradient id="h{{ $u }}" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#ffffff" stop-opacity=".9"/><stop offset="1" stop-color="#8fbcf8" stop-opacity="0"/></radialGradient>
        <filter id="s{{ $u }}" x="-30%" y="-30%" width="160%" height="170%"><feDropShadow dx="0" dy="14" stdDeviation="11" flood-color="#0a2853" flood-opacity=".26"/></filter>
    </defs>

    <ellipse cx="260" cy="170" rx="250" ry="150" fill="url(#h{{ $u }})"/>

    {{-- document stack --}}
    <g class="ha-par" data-depth="6"><g class="ha-float" style="--d:-0.6s" filter="url(#s{{ $u }})">
        <rect x="150" y="70" width="170" height="150" rx="22" fill="url(#b{{ $u }})" transform="rotate(8 235 145)"/>
        <g transform="rotate(-8 260 140)">
            <rect x="170" y="34" width="168" height="196" rx="18" fill="url(#d{{ $u }})" stroke="#fff" stroke-width="3"/>
            <rect x="192" y="62" width="92" height="12" rx="6" fill="#2f7be8"/>
            <rect x="192" y="88" width="126" height="10" rx="5" fill="#8fbcf8"/>
            <rect x="192" y="110" width="126" height="10" rx="5" fill="#bcd6f7"/>
            <rect x="192" y="132" width="96" height="10" rx="5" fill="#bcd6f7"/>
            <circle cx="308" cy="198" r="34" fill="#1257b6"/><circle cx="308" cy="192" r="34" fill="url(#b{{ $u }})" stroke="#fff" stroke-width="5"/>
            <path d="m292 192 12 12 22-24" fill="none" stroke="#fff" stroke-width="9" stroke-linecap="round" stroke-linejoin="round"/>
        </g>
    </g></g>

    {{-- glowing ring --}}
    <g fill="none" stroke="#fff"><ellipse cx="262" cy="232" rx="212" ry="46" stroke-opacity=".85" stroke-width="4" transform="rotate(-8 262 232)"/><ellipse cx="262" cy="232" rx="196" ry="38" stroke="#8fbcf8" stroke-opacity=".6" stroke-width="2" transform="rotate(-8 262 232)"/></g>

    {{-- floating tiles --}}
    <g class="ha-par" data-depth="18">
        <g class="ha-float" style="--d:-1.8s" filter="url(#s{{ $u }})"><g transform="translate(64 78) rotate(-8)"><rect width="64" height="64" rx="16" fill="url(#b{{ $u }})"/><circle cx="32" cy="25" r="10" fill="#fff"/><path d="M14 52c1-11 8-16 18-16s17 5 18 16z" fill="#fff"/></g></g>
        <g class="ha-float" style="--d:-3s" filter="url(#s{{ $u }})"><g transform="translate(398 36) rotate(8)"><path d="M26 0l26 10v20c0 18-11 28-26 34C11 58 0 48 0 30V10z" fill="url(#b{{ $u }})"/><path d="m14 30 8 8 16-18" fill="none" stroke="#fff" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/></g></g>
        <g class="ha-float" style="--d:-2.2s" filter="url(#s{{ $u }})"><g transform="translate(416 176) rotate(6)"><rect width="66" height="66" rx="16" fill="url(#b{{ $u }})"/><rect x="14" y="36" width="9" height="16" rx="2" fill="#fff"/><rect x="29" y="24" width="9" height="28" rx="2" fill="#fff"/><rect x="44" y="14" width="9" height="38" rx="2" fill="#fff"/></g></g>
    </g>

    <g fill="#8fbcf8" opacity=".7"><rect x="352" y="20" width="16" height="16" rx="4" transform="rotate(14 360 28)"/><rect x="470" y="130" width="12" height="12" rx="3"/></g>
    <g fill="#fff"><path d="M90 200l3 7 7 3-7 3-3 7-3-7-7-3 7-3z"/><path d="M470 270l2.4 5.6 5.6 2.4-5.6 2.4-2.4 5.6-2.4-5.6-5.6-2.4 5.6-2.4z"/></g>
</svg>
