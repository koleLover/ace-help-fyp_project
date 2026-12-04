{{-- Large hero scene for General Info (Knowledge Explorer): open book, holographic ACE, bulb, glass panels, magnifier and light trails --}}
<svg class="ex-art" viewBox="0 0 680 420" role="img" aria-label="Open ACE knowledge book with a holographic ACE logo and a light bulb" xmlns="http://www.w3.org/2000/svg">
    <defs>
        <linearGradient id="xg-pl" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#fff"/><stop offset="1" stop-color="#d6e4fb"/></linearGradient>
        <linearGradient id="xg-pr" x1="1" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#fff"/><stop offset="1" stop-color="#cfe0fa"/></linearGradient>
        <linearGradient id="xg-cover" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#3b8cf0"/><stop offset="1" stop-color="#1257b6"/></linearGradient>
        <linearGradient id="xg-glass" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#fff" stop-opacity=".55"/><stop offset="1" stop-color="#9ec3ff" stop-opacity=".18"/></linearGradient>
        <linearGradient id="xg-holo" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#e9f2ff"/><stop offset=".5" stop-color="#9ec9ff"/><stop offset="1" stop-color="#c8b8ff"/></linearGradient>
        <linearGradient id="xg-trail" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#7fb0ff" stop-opacity="0"/><stop offset=".5" stop-color="#bfe0ff" stop-opacity=".95"/><stop offset="1" stop-color="#c8b8ff" stop-opacity="0"/></linearGradient>
        <radialGradient id="xg-bulb" cx=".4" cy=".35" r=".75"><stop offset="0" stop-color="#fff7c2"/><stop offset=".55" stop-color="#ffd54a"/><stop offset="1" stop-color="#f6a81c"/></radialGradient>
        <radialGradient id="xg-glow" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#ffe58a" stop-opacity=".9"/><stop offset="1" stop-color="#ffe58a" stop-opacity="0"/></radialGradient>
        <radialGradient id="xg-halo" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#6fa4ff" stop-opacity=".55"/><stop offset="1" stop-color="#6fa4ff" stop-opacity="0"/></radialGradient>
        <filter id="xg-shadow" x="-30%" y="-30%" width="160%" height="170%"><feDropShadow dx="0" dy="16" stdDeviation="12" flood-color="#020b2a" flood-opacity=".5"/></filter>
        <filter id="xg-blur"><feGaussianBlur stdDeviation="5"/></filter>
    </defs>

    <ellipse cx="340" cy="270" rx="320" ry="150" fill="url(#xg-halo)"/>

    {{-- circular light trails --}}
    <g class="ex-trails" fill="none" stroke-linecap="round">
        <ellipse class="ex-trail ex-trail--1" cx="340" cy="262" rx="300" ry="96" stroke="url(#xg-trail)" stroke-width="3" transform="rotate(-8 340 262)"/>
        <ellipse class="ex-trail ex-trail--2" cx="340" cy="262" rx="262" ry="78" stroke="url(#xg-trail)" stroke-width="2" transform="rotate(10 340 262)"/>
        <ellipse cx="340" cy="320" rx="236" ry="44" stroke="#fff" stroke-opacity=".5" stroke-width="2"/>
        <ellipse cx="340" cy="320" rx="214" ry="36" stroke="#7fb0ff" stroke-opacity=".6" stroke-width="2"/>
    </g>

    {{-- floating glass panels (back) --}}
    <g class="ha-par" data-depth="16">
        <g class="ha-float" style="--d:-0.8s"><g filter="url(#xg-shadow)" transform="translate(60 74) skewY(-6)">
            <rect width="108" height="108" rx="20" fill="url(#xg-glass)" stroke="#fff" stroke-opacity=".8" stroke-width="2"/>
            <circle cx="54" cy="54" r="27" fill="#2f7be8"/>
            <rect x="50.5" y="41" width="7" height="7" rx="3.5" fill="#fff"/><rect x="50.5" y="52" width="7" height="19" rx="3" fill="#fff"/>
        </g></g>
        <g class="ha-float" style="--d:-2.4s"><g filter="url(#xg-shadow)" transform="translate(510 92) skewY(8)">
            <rect width="132" height="88" rx="18" fill="url(#xg-glass)" stroke="#fff" stroke-opacity=".8" stroke-width="2"/>
            <rect x="18" y="22" width="76" height="9" rx="4.5" fill="#bfe0ff"/><rect x="18" y="42" width="94" height="9" rx="4.5" fill="#8fbcf8"/><rect x="18" y="62" width="52" height="9" rx="4.5" fill="#6fa4ff"/>
        </g></g>
    </g>

    {{-- glowing bulb --}}
    <g class="ha-par" data-depth="10">
        <g class="ha-float" style="--d:-1.5s">
            <circle cx="470" cy="62" r="78" fill="url(#xg-glow)"/>
            <g stroke="#ffd54a" stroke-width="4" stroke-linecap="round" opacity=".95">
                <path d="M470 -4v-14"/><path d="M418 12l-10-10"/><path d="M522 12l10-10"/><path d="M400 62h-14"/><path d="M540 62h14"/>
            </g>
            <circle cx="470" cy="62" r="40" fill="url(#xg-bulb)"/>
            <ellipse cx="456" cy="48" rx="11" ry="16" fill="#fff" opacity=".5" transform="rotate(25 456 48)"/>
            <path d="M457 70c4 8 8-6 13 2s9-10 13 0" fill="none" stroke="#e08a00" stroke-width="3" stroke-linecap="round"/>
            <rect x="450" y="98" width="40" height="9" rx="3" fill="#b4c6e0"/><rect x="453" y="108" width="34" height="9" rx="3" fill="#8ea6c8"/><rect x="459" y="118" width="22" height="7" rx="3.5" fill="#6b86ae"/>
        </g>
    </g>

    {{-- open book + holographic ACE above it --}}
    <g class="ha-par" data-depth="6">
        <g class="ha-float" style="--d:-0.4s">
            <g class="ex-holo">
                <ellipse cx="340" cy="206" rx="104" ry="22" fill="none" stroke="url(#xg-holo)" stroke-width="2.5" opacity=".85"/>
                <ellipse cx="340" cy="206" rx="78" ry="15" fill="none" stroke="#fff" stroke-opacity=".5" stroke-width="1.5"/>
                <path d="M262 206L292 118M418 206L388 118" stroke="#bfe0ff" stroke-opacity=".28" stroke-width="2"/>
                <text x="340" y="170" text-anchor="middle" font-family="'Open Sans', sans-serif" font-size="74" font-weight="800" letter-spacing="3" fill="url(#xg-holo)" opacity=".95" filter="url(#xg-blur)">ACE</text>
                <text x="340" y="170" text-anchor="middle" font-family="'Open Sans', sans-serif" font-size="74" font-weight="800" letter-spacing="3" fill="url(#xg-holo)" fill-opacity=".55" stroke="#fff" stroke-opacity=".9" stroke-width="2">ACE</text>
                <circle cx="340" cy="206" r="3" fill="#fff"/>
            </g>
            <g transform="translate(340 296) scale(1.5) translate(-290 -292)"><g filter="url(#xg-shadow)">
                <polygon points="96,268 290,322 484,252 484,272 290,342 96,288" fill="url(#xg-cover)"/>
                <polygon points="108,262 290,312 472,246 472,258 290,326 108,274" fill="#0b2f73"/>
                <polygon points="116,222 290,262 290,318 116,274" fill="url(#xg-pl)"/>
                <polygon points="290,262 464,198 464,254 290,318" fill="url(#xg-pr)"/>
                <polygon points="290,262 290,318 284,316 284,262" fill="#b9cdee"/>
                <g stroke="#9fc2f2" stroke-width="3.2" stroke-linecap="round">
                    <path d="M140 232l124 28"/><path d="M140 244l124 28"/><path d="M140 256l124 28"/><path d="M140 268l108 24"/>
                </g>
                <g stroke="#9fc2f2" stroke-width="3.2" stroke-linecap="round" transform="translate(290 262) skewY(-20.2)"><path d="M18 14h138"/><path d="M18 26h120"/><path d="M18 38h130"/></g>
            </g></g>
        </g>
    </g>

    {{-- magnifier + floating digital book (front) --}}
    <g class="ha-par" data-depth="22">
        <g class="ha-float" style="--d:-3.1s" filter="url(#xg-shadow)">
            <circle cx="98" cy="318" r="40" fill="#bfe0ff" fill-opacity=".22" stroke="#fff" stroke-opacity=".9" stroke-width="5"/>
            <path d="M126 346l36 36" stroke="#fff" stroke-opacity=".9" stroke-width="9" stroke-linecap="round"/>
            <rect x="92" y="296" width="12" height="12" rx="6" fill="#fff" fill-opacity=".9"/><rect x="92.5" y="312" width="11" height="26" rx="4" fill="#fff" fill-opacity=".9"/>
        </g>
        <g class="ha-float" style="--d:-1.9s"><g filter="url(#xg-shadow)" transform="translate(556 292) skewY(-10)">
            <rect width="84" height="64" rx="12" fill="url(#xg-glass)" stroke="#fff" stroke-opacity=".8" stroke-width="2"/>
            <path d="M42 14v38M42 16c-8-6-20-6-28-2v34c8-4 20-4 28 2M42 16c8-6 20-6 28-2v34c-8-4-20-4-28 2" fill="none" stroke="#fff" stroke-width="3" stroke-linejoin="round"/>
        </g></g>
    </g>

    <g fill="#fff" opacity=".95">
        <path d="M150 40l3 7 7 3-7 3-3 7-3-7-7-3 7-3z"/><path d="M620 250l2.4 5.6 5.6 2.4-5.6 2.4-2.4 5.6-2.4-5.6-5.6-2.4 5.6-2.4z"/><path d="M250 392l2 4.6 4.6 2-4.6 2-2 4.6-2-4.6-4.6-2 4.6-2z"/>
    </g>
</svg>
