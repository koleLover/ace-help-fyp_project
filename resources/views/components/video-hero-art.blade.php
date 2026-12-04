{{-- Hero illustration for the Videos page: a 3D video player, a clapperboard and two small floating tiles --}}
<svg class="gi-hero-art" viewBox="0 0 540 340" role="img" aria-label="A video player" xmlns="http://www.w3.org/2000/svg">
    <defs>
        <linearGradient id="vh-glass" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ffffff" stop-opacity=".97"/><stop offset="1" stop-color="#bcd7fb" stop-opacity=".85"/></linearGradient>
        <linearGradient id="vh-screen" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#3b8cf0"/><stop offset="1" stop-color="#0f3f94"/></linearGradient>
        <linearGradient id="vh-clap" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#3b8cf0"/><stop offset="1" stop-color="#1257b6"/></linearGradient>
        <radialGradient id="vh-halo" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#ffffff" stop-opacity=".85"/><stop offset="1" stop-color="#8fbcf8" stop-opacity="0"/></radialGradient>
        <filter id="vh-shadow" x="-30%" y="-30%" width="160%" height="170%"><feDropShadow dx="0" dy="14" stdDeviation="11" flood-color="#0a2853" flood-opacity=".28"/></filter>
    </defs>

    <ellipse cx="270" cy="170" rx="260" ry="150" fill="url(#vh-halo)"/>
    <ellipse cx="270" cy="236" rx="250" ry="58" fill="none" stroke="#fff" stroke-opacity=".85" stroke-width="3" transform="rotate(-6 270 236)"/>
    <ellipse cx="270" cy="236" rx="236" ry="50" fill="none" stroke="#8fbcf8" stroke-opacity=".6" stroke-width="2" transform="rotate(-6 270 236)"/>

    {{-- player --}}
    <g class="ha-par" data-depth="8">
        <g class="ha-float" style="--d:-1.2s"><g filter="url(#vh-shadow)" transform="translate(120 36) rotate(-7)">
            <rect width="290" height="190" rx="22" fill="url(#vh-glass)" stroke="#fff" stroke-width="3"/>
            <rect x="14" y="14" width="262" height="140" rx="12" fill="url(#vh-screen)"/>
            <circle cx="145" cy="84" r="34" fill="#fff" opacity=".95"/>
            <polygon points="135,66 135,102 166,84" fill="#1257b6"/>
            <rect x="26" y="136" width="238" height="5" rx="2.5" fill="#fff" opacity=".35"/>
            <rect x="26" y="136" width="128" height="5" rx="2.5" fill="#8fbcf8"/>
            <circle cx="154" cy="138.5" r="6" fill="#fff"/>
            <g fill="#8fbcf8"><polygon points="150,166 160,171 150,176"/><rect x="164" y="166" width="3" height="10" rx="1"/></g>
        </g></g>
    </g>

    {{-- clapperboard --}}
    <g class="ha-par" data-depth="18">
        <g class="ha-float" style="--d:-2.6s"><g filter="url(#vh-shadow)" transform="translate(418 22) rotate(12)">
            <rect y="22" width="86" height="64" rx="9" fill="url(#vh-clap)"/>
            <rect x="12" y="48" width="44" height="7" rx="3.5" fill="#fff" opacity=".9"/>
            <rect x="12" y="62" width="30" height="7" rx="3.5" fill="#fff" opacity=".6"/>
            <g transform="rotate(-9 0 22)"><rect y="0" width="90" height="24" rx="6" fill="#fff"/>
                <polygon points="8,0 24,0 14,24 -2,24" fill="#1257b6"/><polygon points="36,0 52,0 42,24 26,24" fill="#1257b6"/><polygon points="64,0 80,0 70,24 54,24" fill="#1257b6"/></g>
        </g></g>
    </g>

    {{-- small tiles --}}
    <g class="ha-par" data-depth="20">
        <g class="ha-float" style="--d:-0.4s"><g filter="url(#vh-shadow)" transform="translate(52 116) rotate(-8)">
            <rect width="66" height="66" rx="16" fill="url(#vh-glass)" stroke="#fff" stroke-width="2"/>
            <g transform="translate(13 13) scale(1.7)" fill="none" stroke="#2f7be8" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! config('ace.icons')['briefcase'] ?? '' !!}</g>
        </g></g>
        <g class="ha-float" style="--d:-3.2s"><g filter="url(#vh-shadow)" transform="translate(414 176) rotate(8)">
            <rect width="70" height="70" rx="17" fill="url(#vh-glass)" stroke="#fff" stroke-width="2"/>
            <polygon points="27,20 27,50 52,35" fill="#3b8cf0"/>
        </g></g>
    </g>

    <g fill="#fff" opacity=".95"><path d="M70 60l3 7 7 3-7 3-3 7-3-7-7-3 7-3z"/><path d="M500 150l2.4 5.6 5.6 2.4-5.6 2.4-2.4 5.6-2.4-5.6-5.6-2.4 5.6-2.4z"/></g>
</svg>
