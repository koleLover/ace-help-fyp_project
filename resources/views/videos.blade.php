@extends('layouts.app')

@section('title', 'Video Tutorials · ACE Interactive Journey')

@section('content')
@php
    $roleIcons = ['firm' => 'building', 'cosec' => 'briefcase', 'assistant' => 'people', 'director' => 'person'];
    $vids = collect($videos);
    $catIcons = collect($categories)->pluck('icon', 'key');
    // roles that have videos, plus an "all" entry used for all roles and for search results
    $sides = collect(config('ace.roles'))
        ->map(fn ($r) => ['slug' => $r['slug'], 'name' => $r['name'], 'accent' => $r['accent'], 'icon' => $roleIcons[$r['slug']] ?? 'person',
            'items' => $vids->filter(fn ($v) => in_array($r['slug'], $v['roles']))])
        ->filter(fn ($s) => $s['items']->count() > 0)
        ->values();
    $sides->push(['slug' => 'all', 'name' => 'All roles', 'accent' => '#1257b6', 'icon' => 'layers', 'items' => $vids]);
@endphp
<div class="site-shell">
    <header class="topbar">
        <x-logo />
        <x-topnav active="videos" />
        <a class="button button--primary" href="https://www.youtube.com/playlist?list={{ $playlist }}" target="_blank" rel="noreferrer">YouTube playlist <x-icon name="arrow" :size="18" /></a>
    </header>

    <main class="gi gi--wide">
        <section class="gi-hero2 gi-hero2--sm">
            <div class="gi-hero2__copy">
                <span class="gi-hero__tag">Video Tutorials</span>
                <h1>Watch and Learn ACE</h1>
                <p>Find the right tutorial for your role. Learn ACE step by step with clear and easy-to-follow videos.</p>
                <form class="gi-search" role="search" onsubmit="return false">
                    <x-icon name="review" :size="20" />
                    <input type="search" id="vd-search" placeholder="What would you like to learn?" autocomplete="off" aria-label="Search videos">
                    <button type="submit" class="gi-search__go" aria-label="Search"><x-icon name="arrow" :size="18" /></button>
                </form>
            </div>
            <div class="gi-hero2__art"><x-video-hero-art /></div>
        </section>

        {{-- Step 1: choose a role --}}
        <section id="vd-roles">
            <h2 class="vd-step"><span>1</span> Find tutorials by role</h2>
            <div class="vd-roles">
                @foreach ($sides->where('slug', '!=', 'all') as $s)
                    <button type="button" class="vd-role" data-role="{{ $s['slug'] }}" data-name="{{ $s['name'] }}">
                        <span class="vd-role__scene" aria-hidden="true">
                            <span class="vd-role__layer vd-role__layer--back"></span>
                            <span class="vd-role__layer vd-role__layer--mid"><i></i><i></i></span>
                            <span class="vd-role__layer vd-role__layer--front"><x-icon :name="$s['icon']" :size="30" /></span>
                            <span class="vd-role__play"><x-icon name="arrow" :size="18" /></span>
                        </span>
                        <span class="vd-role__text">
                            <strong>{{ $s['name'] }}</strong>
                            <small>{{ $s['items']->count() }} {{ $s['items']->count() === 1 ? 'video' : 'videos' }}</small>
                        </span>
                    </button>
                @endforeach
            </div>
            <p class="vd-all"><button type="button" data-role="all" data-name="all roles">Or show all {{ $vids->count() }} videos</button></p>
        </section>

        {{-- Step 2: the selected role and its videos --}}
        <section id="vd-list" hidden>
            <div class="vd-listhead">
                <h2 class="vd-step"><span>2</span> Videos for <em id="vd-rolename"></em></h2>
                <button type="button" class="button button--outline vd-change" id="vd-back"><x-icon name="chevron" :size="16" /> Change role</button>
            </div>

            <div class="vd-panel">
                <div class="vd-side">
                    @foreach ($sides as $s)
                        <aside class="vd-sidebox" data-side="{{ $s['slug'] }}" hidden>
                            <div class="vd-rolecard" style="--a: {{ $s['accent'] }}; --a2: {{ $s['accent'] }}">
                                <span class="vd-rolecard__art"><x-gi-art :icon="$s['icon']" /></span>
                                <div>
                                    <strong>{{ $s['slug'] === 'all' ? 'All roles' : $s['name'] }}</strong>
                                    <small>{{ $s['slug'] === 'all' ? 'Every tutorial in one list' : 'Tutorials for '.$s['name'].' role' }}</small>
                                </div>
                            </div>
                            <nav class="vd-cats" aria-label="Categories">
                                <button type="button" class="vd-cat vd-cat--on" data-cat="all">
                                    <x-icon name="arrow" :size="16" /> <span>All Videos</span> <em>{{ $s['items']->count() }}</em>
                                </button>
                                @foreach ($categories as $c)
                                    @php($n = $s['items']->where('category', $c['key'])->count())
                                    @if ($n > 0)
                                        <button type="button" class="vd-cat" data-cat="{{ $c['key'] }}">
                                            <x-icon :name="$c['icon']" :size="16" /> <span>{{ $c['key'] }}</span> <em>{{ $n }}</em>
                                        </button>
                                    @endif
                                @endforeach
                            </nav>
                        </aside>
                    @endforeach
                </div>

                <div class="vd-main">
                    <p id="vd-empty" class="vd-empty" hidden>No video found. Try another word.</p>
                    <div class="vd2-grid">
                        @foreach ($videos as $v)
                            <button type="button" class="vd2-card" data-roles="{{ implode(' ', $v['roles']) }}" data-cat="{{ $v['category'] }}"
                                    data-video="{{ $v['id'] }}" data-title="{{ $v['title'] }}" data-desc="{{ $v['desc'] }}">
                                <span class="vd2-card__thumb">
                                    <img src="https://img.youtube.com/vi/{{ $v['id'] }}/hqdefault.jpg" alt="">
                                    <span class="vd2-card__play"><svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path d="M8 5v14l11-7z" fill="currentColor"/></svg></span>
                                    <span class="vd2-card__chip">Video {{ $loop->iteration }}</span>
                                </span>
                                <span class="vd2-card__body">
                                    <small>{{ $v['category'] }}</small>
                                    <strong>{{ $v['title'] }}</strong>
                                    <span class="vd2-card__desc">{{ $v['desc'] }}</span>
                                    <span class="vd2-card__go">Watch video <x-icon name="arrow" :size="16" /></span>
                                </span>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <x-logo :inverse="true" />
    </footer>
</div>

<dialog class="gi-modal vd-modal" id="vd-modal" aria-label="Video player">
    <div class="vd-modal__bar">
        <strong id="vd-title"></strong>
        <button type="button" class="gi-pop__close" id="vd-close" aria-label="Close">✕</button>
    </div>
    <div class="vd-modal__frame" id="vd-frame"></div>
</dialog>

<script>
(function () {
    var rolesBox = document.getElementById('vd-roles'), listBox = document.getElementById('vd-list');
    var cards = document.querySelectorAll('.vd2-card'), search = document.getElementById('vd-search');
    var empty = document.getElementById('vd-empty');
    var state = { test: function () { return true; }, side: 'all', cat: 'all' };

    function render() {
        var n = 0;
        cards.forEach(function (c) {
            var ok = state.test(c) && (state.cat === 'all' || c.dataset.cat === state.cat);
            c.hidden = !ok;
            if (ok) n++;
        });
        empty.hidden = n > 0;
        document.querySelectorAll('.vd-sidebox').forEach(function (b) { b.hidden = b.dataset.side !== state.side; });
        document.querySelectorAll('.vd-cat').forEach(function (b) { b.classList.toggle('vd-cat--on', b.dataset.cat === state.cat); });
    }
    function open(label, side, test) {
        state.test = test; state.side = side; state.cat = 'all';
        document.getElementById('vd-rolename').textContent = label;
        rolesBox.hidden = true;
        listBox.hidden = false;
        render();
    }
    function showRole(role, name) {
        open(role === 'all' ? 'all roles' : name, role, function (c) {
            return role === 'all' || c.dataset.roles.split(' ').indexOf(role) > -1;
        });
        history.replaceState(null, '', '#' + role);
        if (search) search.value = '';
        listBox.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
    document.querySelectorAll('[data-role]').forEach(function (b) {
        b.addEventListener('click', function () { showRole(b.dataset.role, b.dataset.name); });
    });
    document.querySelectorAll('.vd-cat').forEach(function (b) {
        b.addEventListener('click', function () { state.cat = b.dataset.cat; render(); });
    });
    document.getElementById('vd-back').addEventListener('click', function () {
        listBox.hidden = true; rolesBox.hidden = false;
        if (search) search.value = '';
        history.replaceState(null, '', location.pathname);
        rolesBox.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
    if (search) search.addEventListener('input', function () {
        var q = search.value.trim().toLowerCase();
        if (!q) { listBox.hidden = true; rolesBox.hidden = false; return; }
        open('“' + search.value.trim() + '”', 'all', function (c) {
            return (c.dataset.title + ' ' + c.dataset.desc + ' ' + c.dataset.cat).toLowerCase().indexOf(q) > -1;
        });
    });
    var h = location.hash.slice(1), pre = h && document.querySelector('[data-role="' + h + '"]');
    if (pre) showRole(h, pre.dataset.name);

    /* 3D tilt on the role cards */
    document.querySelectorAll('.vd-role').forEach(function (card) {
        card.addEventListener('mousemove', function (e) {
            var r = card.getBoundingClientRect();
            var x = (e.clientX - r.left) / r.width - 0.5, y = (e.clientY - r.top) / r.height - 0.5;
            card.style.setProperty('--ry', (x * 14).toFixed(1) + 'deg');
            card.style.setProperty('--rx', (-y * 12).toFixed(1) + 'deg');
        });
        card.addEventListener('mouseleave', function () {
            card.style.setProperty('--ry', '0deg'); card.style.setProperty('--rx', '0deg');
        });
    });

    var m = document.getElementById('vd-modal'), f = document.getElementById('vd-frame');
    document.querySelectorAll('[data-video]').forEach(function (b) {
        b.addEventListener('click', function () {
            document.getElementById('vd-title').textContent = b.dataset.title;
            var i = document.createElement('iframe');
            i.src = 'https://www.youtube-nocookie.com/embed/' + b.dataset.video + '?autoplay=1&rel=0';
            i.title = b.dataset.title;
            i.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
            i.allowFullscreen = true;
            f.innerHTML = '';
            f.appendChild(i);
            m.showModal();
        });
    });
    document.getElementById('vd-close').addEventListener('click', function () { m.close(); });
    m.addEventListener('click', function (e) { if (e.target === m) m.close(); });
    m.addEventListener('close', function () { f.innerHTML = ''; });
})();
</script>
@endsection
