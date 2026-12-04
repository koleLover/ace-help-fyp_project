{{-- Hero illustration for General Info: open ACE knowledge book, glowing light bulb and floating info panels --}}
<svg class="gi-hero-art" viewBox="0 0 580 420" role="img" aria-label="An open ACE knowledgebook with a light bulb" xmlns="http://www.w3.org/2000/svg">
    <defs>
        <linearGradient id="gb-page-l" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ffffff"/><stop offset="1" stop-color="#dbe8fb"/></linearGradient>
        <linearGradient id="gb-page-r" x1="1" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#ffffff"/><stop offset="1" stop-color="#d3e3fa"/></linearGradient>
        <linearGradient id="gb-cover" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#2f7be8"/><stop offset="1" stop-color="#0f3f94"/></linearGradient>
        <linearGradient id="gb-glass" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ffffff" stop-opacity=".95"/><stop offset="1" stop-color="#bcd7fb" stop-opacity=".78"/></linearGradient>
        <radialGradient id="gb-bulb" cx=".4" cy=".35" r=".75"><stop offset="0" stop-color="#fff7c2"/><stop offset=".55" stop-color="#ffd54a"/><stop offset="1" stop-color="#f6a81c"/></radialGradient>
        <radialGradient id="gb-glow" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#ffe58a" stop-opacity=".85"/><stop offset="1" stop-color="#ffe58a" stop-opacity="0"/></radialGradient>
        <radialGradient id="gb-halo" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#ffffff" stop-opacity=".9"/><stop offset="1" stop-color="#8fbcf8" stop-opacity="0"/></radialGradient>
        <filter id="gb-shadow" x="-30%" y="-30%" width="160%" height="170%"><feDropShadow dx="0" dy="14" stdDeviation="11" flood-color="#0a2853" flood-opacity=".28"/></filter>
    </defs>

    <ellipse cx="290" cy="270" rx="270" ry="140" fill="url(#gb-halo)"/>
    <ellipse cx="290" cy="318" rx="230" ry="46" fill="none" stroke="#fff" stroke-opacity=".8" stroke-width="3"/>
    <ellipse cx="290" cy="318" rx="214" ry="40" fill="none" stroke="#8fbcf8" stroke-opacity=".6" stroke-width="2"/>

    {{-- floating panels (back) --}}
    <g class="ha-par" data-depth="16">
        <g class="ha-float" style="--d:-0.8s"><g filter="url(#gb-shadow)" transform="translate(60 56) skewY(-6)">
            <rect width="104" height="104" rx="18" fill="url(#gb-glass)" stroke="#fff" stroke-width="2"/>
            <circle cx="52" cy="52" r="26" fill="#1c5fc4"/>
            <rect x="48.5" y="40" width="7" height="7" rx="3.5" fill="#fff"/><rect x="48.5" y="51" width="7" height="18" rx="3" fill="#fff"/>
        </g></g>
        <g class="ha-float" style="--d:-2.4s"><g filter="url(#gb-shadow)" transform="translate(436 70) skewY(8)">
            <rect width="124" height="84" rx="16" fill="url(#gb-glass)" stroke="#fff" stroke-width="2"/>
            <rect x="18" y="22" width="70" height="9" rx="4.5" fill="#2f7be8"/><rect x="18" y="40" width="88" height="9" rx="4.5" fill="#3b8cf0"/><rect x="18" y="58" width="48" height="9" rx="4.5" fill="#8fbcf8"/>
        </g></g>
    </g>

    {{-- light bulb --}}
    <g class="ha-par" data-depth="10">
        <g class="ha-float" style="--d:-1.5s">
            <circle cx="326" cy="62" r="70" fill="url(#gb-glow)"/>
            <g stroke="#ffd54a" stroke-width="4" stroke-linecap="round" opacity=".9">
                <path d="M326 -2v-14"/><path d="M276 14l-10-10"/><path d="M376 14l10-10"/><path d="M258 62h-14"/><path d="M394 62h14"/>
            </g>
            <circle cx="326" cy="62" r="40" fill="url(#gb-bulb)"/>
            <ellipse cx="312" cy="48" rx="11" ry="16" fill="#fff" opacity=".5" transform="rotate(25 312 48)"/>
            <path d="M313 70c4 8 8-6 13 2s9-10 13 0" fill="none" stroke="#e08a00" stroke-width="3" stroke-linecap="round"/>
            <rect x="306" y="98" width="40" height="9" rx="3" fill="#9fb4cf"/>
            <rect x="309" y="108" width="34" height="9" rx="3" fill="#7f97b8"/>
            <rect x="315" y="118" width="22" height="7" rx="3.5" fill="#5f7aa0"/>
        </g>
    </g>

    {{-- open book --}}
    <g class="ha-par" data-depth="6">
        <g class="ha-float" style="--d:-0.4s"><g transform="translate(290 292) scale(1.2) translate(-290 -292)"><g filter="url(#gb-shadow)">
            <polygon points="96,268 290,322 484,252 484,272 290,342 96,288" fill="url(#gb-cover)"/>
            <polygon points="108,262 290,312 472,246 472,258 290,326 108,274" fill="#0b2f73"/>
            <polygon points="116,222 290,262 290,318 116,274" fill="url(#gb-page-l)"/>
            <polygon points="290,262 464,198 464,254 290,318" fill="url(#gb-page-r)"/>
            <polygon points="290,262 290,318 284,316 284,262" fill="#c3d6f2"/>
            <g stroke="#9fc2f2" stroke-width="3.2" stroke-linecap="round">
                <path d="M140 232l124 28"/><path d="M140 244l124 28"/><path d="M140 256l124 28"/><path d="M140 268l108 24"/>
            </g>
            <g transform="translate(290 262) skewY(-20.2)">
                <text x="87" y="37" text-anchor="middle" font-family="'Open Sans', sans-serif" font-size="36" font-weight="800" font-style="italic" letter-spacing="1" fill="#1c5fc4" stroke="#ffffff" stroke-width="1" paint-order="stroke">ACE</text>
            </g>
        </g></g></g>
    </g>

    {{-- floating panels (front) --}}
    <g class="ha-par" data-depth="22">
        <g class="ha-float" style="--d:-3.1s"><g filter="url(#gb-shadow)" transform="translate(30 214) skewY(8)">
            <rect width="82" height="86" rx="14" fill="url(#gb-glass)" stroke="#fff" stroke-width="2"/>
            <rect x="14" y="18" width="46" height="8" rx="4" fill="#3b8cf0"/><rect x="14" y="36" width="54" height="8" rx="4" fill="#8fbcf8"/><rect x="14" y="54" width="36" height="8" rx="4" fill="#bcd6f7"/>
        </g></g>
    </g>

    <g fill="#fff" opacity=".95">
        <path d="M120 36l3 7 7 3-7 3-3 7-3-7-7-3 7-3z"/><path d="M520 196l2.4 5.6 5.6 2.4-5.6 2.4-2.4 5.6-2.4-5.6-5.6-2.4 5.6-2.4z"/><path d="M200 372l2 4.6 4.6 2-4.6 2-2 4.6-2-4.6-4.6-2 4.6-2z"/>
    </g>
</svg>
