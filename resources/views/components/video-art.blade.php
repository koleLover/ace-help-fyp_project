{{-- 3D-style illustration for the Videos page: a glass player with floating video cards --}}
<svg class="video-art" viewBox="0 0 520 440" role="img" aria-label="Video tutorials" xmlns="http://www.w3.org/2000/svg">
    <defs>
        <linearGradient id="va-phone" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ffffff"/><stop offset="1" stop-color="#cfe2fb"/></linearGradient>
        <linearGradient id="va-screen" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#3b8cf0"/><stop offset="1" stop-color="#0a2853"/></linearGradient>
        <linearGradient id="va-card" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ffffff" stop-opacity=".95"/><stop offset="1" stop-color="#bcd7fb" stop-opacity=".85"/></linearGradient>
        <radialGradient id="va-glow" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#8fbcf8" stop-opacity=".9"/><stop offset="1" stop-color="#8fbcf8" stop-opacity="0"/></radialGradient>
        <filter id="va-shadow" x="-30%" y="-30%" width="160%" height="170%"><feDropShadow dx="0" dy="14" stdDeviation="12" flood-color="#0a2853" flood-opacity=".25"/></filter>
    </defs>

    <ellipse cx="260" cy="390" rx="210" ry="34" fill="url(#va-glow)"/>
    <ellipse cx="260" cy="388" rx="130" ry="22" fill="#fff" opacity=".8"/>
    <ellipse cx="260" cy="388" rx="130" ry="22" fill="none" stroke="#8fbcf8" stroke-width="3"/>

    {{-- floating cards (back) --}}
    <g class="ha-par" data-depth="16">
        <g class="ha-float" style="--d:-0.6s"><g filter="url(#va-shadow)" transform="translate(40 120) skewY(-8)">
            <rect width="130" height="86" rx="12" fill="url(#va-card)" stroke="#fff" stroke-width="2"/>
            <rect x="10" y="10" width="110" height="52" rx="7" fill="#3b8cf0"/><polygon points="55,24 55,48 76,36" fill="#fff"/>
            <rect x="10" y="68" width="60" height="7" rx="3.5" fill="#8fbcf8"/>
        </g></g>
        <g class="ha-float" style="--d:-2.2s"><g filter="url(#va-shadow)" transform="translate(350 70) skewY(8)">
            <rect width="130" height="86" rx="12" fill="url(#va-card)" stroke="#fff" stroke-width="2"/>
            <rect x="10" y="10" width="110" height="52" rx="7" fill="#1257b6"/><polygon points="55,24 55,48 76,36" fill="#fff"/>
            <rect x="10" y="68" width="76" height="7" rx="3.5" fill="#8fbcf8"/>
        </g></g>
    </g>

    {{-- phone / player --}}
    <g class="ha-par" data-depth="6">
        <g class="ha-float" style="--d:-1.4s"><g filter="url(#va-shadow)">
            <rect x="180" y="40" width="160" height="320" rx="26" fill="url(#va-phone)" stroke="#fff" stroke-width="3"/>
            <rect x="192" y="56" width="136" height="288" rx="18" fill="url(#va-screen)"/>
            <rect x="238" y="62" width="44" height="7" rx="3.5" fill="#0a2853" opacity=".55"/>
            <rect x="206" y="92" width="108" height="64" rx="10" fill="#fff" opacity=".18"/>
            <circle cx="260" cy="214" r="38" fill="#fff" opacity=".96"/>
            <polygon points="249,194 249,234 283,214" fill="#1257b6"/>
            <rect x="206" y="274" width="108" height="8" rx="4" fill="#fff" opacity=".35"/>
            <rect x="206" y="274" width="62" height="8" rx="4" fill="#8fbcf8"/>
            <rect x="206" y="294" width="76" height="7" rx="3.5" fill="#fff" opacity=".3"/>
            <rect x="206" y="310" width="52" height="7" rx="3.5" fill="#fff" opacity=".2"/>
        </g></g>
    </g>

    {{-- floating cards (front) --}}
    <g class="ha-par" data-depth="22">
        <g class="ha-float" style="--d:-3s"><g filter="url(#va-shadow)" transform="translate(30 270) skewY(6)">
            <rect width="124" height="78" rx="12" fill="url(#va-card)" stroke="#fff" stroke-width="2"/>
            <circle cx="30" cy="39" r="17" fill="#2f7be8"/><path d="M22 47c0-8 5-11 8-11s8 3 8 11z" fill="#fff"/><circle cx="30" cy="31" r="5" fill="#fff"/>
            <rect x="56" y="28" width="56" height="7" rx="3.5" fill="#8fbcf8"/><rect x="56" y="43" width="38" height="7" rx="3.5" fill="#bcd6f7"/>
        </g></g>
        <g class="ha-float" style="--d:-0.2s"><g filter="url(#va-shadow)" transform="translate(372 244) skewY(-6)">
            <rect width="124" height="78" rx="12" fill="url(#va-card)" stroke="#fff" stroke-width="2"/>
            <rect x="14" y="14" width="26" height="50" rx="5" fill="#2f7be8"/><rect x="46" y="28" width="26" height="36" rx="5" fill="#8fbcf8"/><rect x="78" y="40" width="26" height="24" rx="5" fill="#bcd6f7"/>
        </g></g>
    </g>
</svg>
