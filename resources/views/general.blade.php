@extends('layouts.app')

@section('title', 'General Info · ACE Interactive Journey')

@section('content')
<div class="site-shell gi-page">
    <header class="topbar">
        <x-logo />
        <x-topnav active="general" />
        <a class="button button--primary" href="{{ route('home') }}">Back home <x-icon name="arrow" :size="18" /></a>
    </header>

    <main class="ex">
        {{-- Left: knowledge navigation --}}
        <aside class="ex-nav">
            <span class="ex-nav__label"><x-icon name="spark" :size="14" /> General Info</span>
            <h1>Knowledge Explorer</h1>
            <p class="ex-nav__sub">Find answers, learn more, and get the most out of ACE.</p>
            <form class="ex-search" id="gi-search-form" role="search" onsubmit="return false">
                <x-icon name="review" :size="20" />
                <input type="search" id="gi-search" placeholder="Search topics..." autocomplete="off" aria-label="Search topics">
                <button type="submit" class="ex-search__go" aria-label="Search"><x-icon name="arrow" :size="16" /></button>
            </form>

            <div class="ex-list" id="ex-list" role="tablist" aria-label="Topics">
                @foreach ($topics as $t)
                    <button type="button" class="ex-item" role="tab" data-topic="{{ $t['id'] }}"
                            data-search="{{ strtolower($t['title'].' '.$t['tagline'].' '.$t['summary']) }}">
                        <span class="ex-item__ic"><x-icon :name="$t['icon']" :size="20" /></span>
                        <span class="ex-item__t">{{ $t['title'] }}</span>
                        <x-icon name="chevron" :size="16" />
                    </button>
                @endforeach
            </div>
            <p class="gi3-empty" id="gi-empty" hidden>No topic matches your search.</p>
            <nav class="ex-pager" id="gi-pager" aria-label="Topic pages" hidden></nav>
        </aside>

        {{-- Right: interactive knowledge showcase --}}
        <section class="ex-stage" id="ex-stage" aria-live="polite">
            <div class="ex-stage__rings" aria-hidden="true"><i></i><i></i></div>
            <div class="ex-stage__art">
                <x-gi-explorer-art />
                <div class="ex-stage__icon" id="ex-icon" aria-hidden="true"></div>
            </div>
            <div class="ex-detail" id="ex-detail"></div>
        </section>
    </main>

    <div class="gi-ai ex-ai">
        <span class="gi-ai__icon"><x-icon name="spark" :size="22" /></span>
        <p><strong>Can't find what you're looking for?</strong> <button type="button" id="gi-ask">Chat with ACE AI for instant help!</button></p>
        <button type="button" class="gi-ai__go" id="gi-ask-2" aria-label="Open ACE AI"><x-icon name="chevron" :size="18" /></button>
    </div>

    <footer class="footer">
        <x-logo :inverse="true" />
    </footer>
</div>

{{-- icons used by the showcase, cloned by the script --}}
<div hidden id="ex-icons">
    @foreach ($topics as $t)
        <span data-ic="{{ $t['id'] }}"><x-icon :name="$t['icon']" :size="44" /></span>
    @endforeach
</div>

@push('after-content')
@include('partials.topic-popups', ['topics' => $topics, 'base' => $base, 'hideGuide' => true])
@endpush

<script>
document.addEventListener('DOMContentLoaded', function () {
    var DATA = @json(collect($topics)->mapWithKeys(fn ($t) => [$t['id'] => ['title' => $t['title'], 'tag' => $t['tagline'], 'text' => $t['summary']]]));
    var input = document.getElementById('gi-search');
    var items = Array.prototype.slice.call(document.querySelectorAll('#ex-list .ex-item'));
    var empty = document.getElementById('gi-empty');
    var pager = document.getElementById('gi-pager');
    var PER = 10, page = 1, current = null;

    function show(id) {
        var d = DATA[id]; if (!d) return;
        current = id;
        var tpl = document.getElementById('tpl-' + id), box = document.getElementById('ex-detail');
        if (tpl) { box.innerHTML = tpl.outerHTML; box.firstElementChild.removeAttribute('id'); box.scrollTop = 0; }
        var src = document.querySelector('#ex-icons [data-ic="' + id + '"]');
        document.getElementById('ex-icon').innerHTML = src ? src.innerHTML : '';
        items.forEach(function (i) { var on = i.dataset.topic === id; i.classList.toggle('is-active', on); i.setAttribute('aria-selected', on); });
        var st = document.getElementById('ex-stage'); st.classList.remove('ex-swap'); void st.offsetWidth; st.classList.add('ex-swap');
    }
    function render(pages) {
        pager.hidden = pages < 2;
        if (pages < 2) { pager.innerHTML = ''; return; }
        var h = '<button type="button" class="gi-pager__btn" data-p="' + (page - 1) + '"' + (page > 1 ? '' : ' disabled') + '>&larr;</button>';
        for (var i = 1; i <= pages; i++) h += '<button type="button" class="gi-pager__num' + (i === page ? ' is-on' : '') + '" data-p="' + i + '" aria-label="Page ' + i + '">' + i + '</button>';
        h += '<button type="button" class="gi-pager__btn" data-p="' + (page + 1) + '"' + (page < pages ? '' : ' disabled') + '>&rarr;</button>';
        pager.innerHTML = h;
    }
    function filter(reset) {
        if (reset !== false) page = 1;
        var q = input.value.trim().toLowerCase(), hits = items.filter(function (c) { return !q || c.dataset.search.indexOf(q) > -1; });
        var pages = Math.max(1, Math.ceil(hits.length / PER));
        if (page > pages) page = pages;
        items.forEach(function (c) { c.hidden = true; });
        var shown = hits.slice((page - 1) * PER, page * PER);
        shown.forEach(function (c) { c.hidden = false; });
        empty.hidden = hits.length > 0;
        render(pages);
        if (shown.length && (!current || shown.map(function (c) { return c.dataset.topic; }).indexOf(current) < 0)) show(shown[0].dataset.topic);
    }
    document.getElementById('ex-list').addEventListener('click', function (e) {
        var b = e.target.closest('.ex-item'); if (b) show(b.dataset.topic);
    });
    pager.addEventListener('click', function (e) {
        var b = e.target.closest('[data-p]'); if (!b || b.disabled) return;
        page = parseInt(b.dataset.p, 10); filter(false);
    });
    input.addEventListener('input', function () { filter(); });
    document.getElementById('gi-search-form').addEventListener('submit', function () { filter(); });

    var fromHash = location.hash ? location.hash.slice(1) : null;
    var pm = document.getElementById('gi-modal'); if (pm && pm.open) pm.close();
    if (fromHash && DATA[fromHash]) {
        var idx = items.findIndex(function (c) { return c.dataset.topic === fromHash; });
        if (idx > -1) { page = Math.floor(idx / PER) + 1; current = fromHash; }
    }
    filter(false);
    if (fromHash && DATA[fromHash]) show(fromHash);

    function ask() { var t = document.querySelector('#ace-chatbot [data-action="toggle"]'); if (t) t.click(); }
    document.getElementById('gi-ask').addEventListener('click', ask);
    document.getElementById('gi-ask-2').addEventListener('click', ask);
});
</script>
@endsection
