@extends('layouts.app')

@section('title', $module['name'].' · ACE Interactive Journey')

@section('content')
<div class="site-shell gi-page">
    <header class="topbar">
        <x-logo />
        <x-topnav active="modules" />
        <a class="button button--primary" href="{{ route('home') }}">Back home <x-icon name="arrow" :size="18" /></a>
    </header>

    <main class="gi gi--split">
        <div class="mod-split">
            <div class="mod-split__left">
                <section class="mh mh--{{ $module['slug'] }}">
                    <div class="mh__copy">
                        <div class="mh__pills">
                            <a class="md-back mh__back" href="{{ route('modules.all') }}"><x-icon name="chevron" :size="16" /> All modules</a>
                        </div>
                        <h1>{{ $module['name'] }}</h1>
                        <p>{{ $module['hero'] ?? $module['intro'] }}</p>
                    </div>
                    <div class="mh__art"><x-module-hero-art :slug="$module['slug']" /></div>
                </section>

                @if (count($module['topics']))
                    @include('partials.topic-grid', ['topics' => $module['topics'], 'base' => $base])
                @else
                    <p class="vd-empty">Guides for this module are coming soon.</p>
                @endif
            </div>

            <aside class="mod-split__right">
                <div class="mod-panel" id="mod-panel" aria-live="polite">
                    <p class="mod-panel__empty">Choose a topic on the left to read it here.</p>
                </div>
            </aside>
        </div>

        <div class="md-more md-more--bar">
            @php
                // Previous and next module in the list (they wrap around at the ends)
                $list = collect($modules)->values();
                $at = $list->search(fn ($m) => $m['slug'] === $module['slug']);
                $nextModule = $at === false ? null : $list[($at + 1) % $list->count()];
                $prevModule = $at === false ? null : $list[($at - 1 + $list->count()) % $list->count()];
            @endphp
            <div class="md-more__row">
                @if ($prevModule && $prevModule['slug'] !== $module['slug'])
                    <a class="button button--outline" href="{{ route('modules', $prevModule['slug']) }}">
                        <span style="display:inline-flex;transform:rotate(180deg)"><x-icon name="arrow" :size="18" /></span> Previous module: {{ $prevModule['name'] }}
                    </a>
                @endif
                @if ($nextModule && $nextModule['slug'] !== $module['slug'])
                    <a class="button button--outline" href="{{ route('modules', $nextModule['slug']) }}">
                        Next module: {{ $nextModule['name'] }} <x-icon name="arrow" :size="18" />
                    </a>
                @endif
            </div>
            <a class="button button--primary md-more__back" href="{{ route('modules.all') }}">
                <x-icon name="chevron" :size="16" class="md-back-icon" /> Back to all modules
            </a>
        </div>
    </main>

    <footer class="footer">
        <x-logo :inverse="true" />
    </footer>
</div>

@if (count($module['topics']))
@push('after-content')
<script>
// On module pages the topic details open in the panel on the right instead of a pop-up window.
(function () {
    var panel = document.getElementById('mod-panel');
    var modal = document.getElementById('gi-modal');
    if (!panel) return;
    if (modal && modal.open) modal.close();
    var cards = document.querySelectorAll('[data-open]');
    function show(id, scroll) {
        var tpl = document.getElementById('tpl-' + id);
        if (!tpl) return;
        panel.innerHTML = tpl.outerHTML;
        panel.firstElementChild.removeAttribute('id');
        if (window.aceStepper) window.aceStepper(panel.firstElementChild);
        var ids = Array.prototype.map.call(cards, function (c) { return c.dataset.open; });
        var i = ids.indexOf(id);
        var nav = document.createElement('div');
        nav.className = 'mod-nav';
        nav.innerHTML =
            '<button type="button" class="mod-nav__btn" data-open="' + (ids[i - 1] || '') + '"' + (i > 0 ? '' : ' disabled') + '>← Previous</button>' +
            '<span class="mod-nav__count">' + (i + 1) + ' of ' + ids.length + '</span>' +
            '<button type="button" class="mod-nav__btn mod-nav__btn--next" data-open="' + (ids[i + 1] || '') + '"' + (i < ids.length - 1 ? '' : ' disabled') + '>Next →</button>';
        panel.firstElementChild.appendChild(nav);
        cards.forEach(function (c) { c.classList.toggle('is-active', c.dataset.open === id); });
        var active = document.querySelector('[data-open="' + id + '"]');
        var art = panel.querySelector('.gi-pop__art');
        var m = active && active.className.match(/gi3--\d/);
        if (art && m) art.classList.add(m[0]);
        if (scroll && window.matchMedia('(max-width: 1000px)').matches) {
            panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }
    document.addEventListener('click', function (e) {
        var b = e.target.closest('[data-open]');
        if (!b) return;
        e.stopPropagation();
        show(b.dataset.open, true);
    }, true);
    if (cards.length) show(cards[0].dataset.open, false);
})();

// Centre the hero illustration: move its objects to the middle of the drawing (where the spinning rings are),
// then centre the drawing in the card.
(function () {
    var svg = document.querySelector('.mod-split__left .mh__art svg');
    if (!svg) return;
    function centre() {
        var parts = svg.querySelectorAll('.ha-float'); if (!parts.length) return;
        svg.style.transform = ''; parts.forEach(function (g) { g.style.translate = ''; });
        var box = svg.getBoundingClientRect(), k = box.width / 440;
        var l = 1e9, r = -1e9;
        parts.forEach(function (g) { var q = g.getBoundingClientRect(); l = Math.min(l, q.left); r = Math.max(r, q.right); });
        var dx = ((box.left + box.width / 2) - (l + r) / 2) / k;
        parts.forEach(function (g) { g.style.translate = dx + 'px 0'; });
        var host = svg.parentElement.getBoundingClientRect();
        svg.style.transform = 'translateX(' + ((host.left + host.width / 2) - (box.left + box.width / 2)) + 'px)';
    }
    centre();
    window.addEventListener('resize', centre);
    window.addEventListener('load', centre);
})();
</script>
@endpush
@endif
@endsection
