{{-- Pop-up window + hidden templates. Needs $topics and $base. --}}
<dialog class="gi-modal" id="gi-modal" aria-labelledby="gi-modal-title">
    <div class="gi-modal__body" id="gi-modal-body"></div>
</dialog>

<div hidden>
@foreach ($topics as $t)
    <section id="tpl-{{ $t['id'] }}" class="gi-pop gi-pop--{{ $t['color'] ?? 'blue' }}">
        <button type="button" class="gi-pop__close" data-close aria-label="Close">✕</button>
        <header class="gi-pop__head">
            <span class="gi-pop__icon"><x-icon :name="$t['icon']" :size="30" /></span>
            <div>
                <small>{{ $t['tagline'] }}@if (!empty($t['badge'])) · {{ $t['badge'] }}@endif</small>
                <h2 id="gi-modal-title">{{ $t['title'] }}</h2>
            </div>
        </header>

        <p class="gi-pop__summary">{!! \App\Support\Rich::html($t['summary']) !!}</p>

        @if (!empty($t['points']))
            <ul class="gi-points">
                @foreach ($t['points'] as $p)
                    <li><x-icon name="check" :size="18" /> <span>{!! \App\Support\Rich::html($p) !!}</span></li>
                @endforeach
            </ul>
        @endif

        @if (!empty($t['cards']))
            <div class="gi-mini">
                @foreach ($t['cards'] as $c)
                    <div><strong>{{ $c['label'] }}</strong><span>{{ $c['text'] }}</span></div>
                @endforeach
            </div>
        @endif

        @if (!empty($t['chain']))
            <div class="gi-chain">
                @foreach ($t['chain'] as $c)
                    <div class="gi-chain__item"><strong>{{ $c['label'] }}</strong><span>{{ $c['text'] }}</span></div>
                    @if (!$loop->last)<x-icon name="arrow" :size="20" />@endif
                @endforeach
            </div>
        @endif

        @if (!empty($t['guide']))
            <x-step-guide :compact="true" />
        @endif

        @if (!empty($t['table']))
            <div class="gi-table-wrap">
                <table class="gi-table">
                    <thead><tr>@foreach ($t['table']['head'] as $h)<th>{{ $h }}</th>@endforeach</tr></thead>
                    <tbody>
                        @foreach ($t['table']['rows'] as $row)
                            <tr>@foreach ($row as $cell)<td>{{ $cell }}</td>@endforeach</tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @if (!empty($t['steps']))
            <ol class="gi-steps">
                @foreach ($t['steps'] as $s)
                    <li><span>{{ $loop->iteration }}</span><div class="gi-steps__body"><p>{!! \App\Support\Rich::html($s) !!}</p>@if (!empty($t['shots'][$loop->index]))<img class="gi-shot" loading="lazy" src="{{ $t['shots'][$loop->index] }}" alt="Step {{ $loop->iteration }} screenshot from ACE">@endif</div></li>
                @endforeach
            </ol>
        @endif

        @if (!empty($t['tip']))
            <div class="gi-note gi-note--tip"><x-icon name="spark" :size="18" /> <p>{!! \App\Support\Rich::html($t['tip']) !!}</p></div>
        @endif
        @if (!empty($t['note']))
            <div class="gi-note"><x-icon name="bell" :size="18" /> <p>{!! \App\Support\Rich::html($t['note']) !!}</p></div>
        @endif

        @if (!empty($t['shot']))
            <img class="gi-shot gi-shot--main" loading="lazy" src="{{ $t['shot'] }}" alt="{{ $t['title'] }} in ACE">
        @else
            <div class="gi-pop__art" aria-hidden="true"><x-gi-art :icon="$t['icon']" /></div>
        @endif

        <footer class="gi-pop__foot {{ ! empty($hideGuide) ? 'gi-pop__foot--end' : '' }}">
            <button type="button" class="gi-pop__done" data-close>Done</button>
        </footer>
    </section>
@endforeach
</div>

<script>
(function () {
    var modal = document.getElementById('gi-modal');
    var body = document.getElementById('gi-modal-body');
    function open(id) {
        var tpl = document.getElementById('tpl-' + id);
        if (!tpl) return;
        body.innerHTML = tpl.outerHTML;
        body.firstElementChild.removeAttribute('id');
        if (window.aceStepper) window.aceStepper(body);
        modal.showModal();
        modal.scrollTop = 0;
        history.replaceState(null, '', '#' + id);
    }
    document.querySelectorAll('[data-open]').forEach(function (b) {
        b.addEventListener('click', function () { open(b.dataset.open); });
    });
    modal.addEventListener('click', function (e) {
        if (e.target === modal || e.target.closest('[data-close]')) modal.close();
    });
    modal.addEventListener('close', function () { history.replaceState(null, '', location.pathname); });
    if (location.hash) open(location.hash.slice(1));
})();
</script>
