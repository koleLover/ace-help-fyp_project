{{-- Shared by General Info and Modules: wide topic cards + one pop-up window filled from hidden templates. Needs $topics and $base. --}}
<div class="gi3-grid" id="gi-topics">
    @foreach ($topics as $t)
        <button type="button" class="gi3 gi3--{{ $loop->index % 5 }}" data-open="{{ $t['id'] }}"
                data-search="{{ strtolower($t['title'].' '.$t['tagline'].' '.$t['summary']) }}">
            <span class="gi3__art"><x-gi-art :icon="$t['icon']" /></span>
            <span class="gi3__body">
                <strong class="gi3__title">{{ $t['title'] }}</strong>
                <span class="gi3__tag">{{ $t['tagline'] }}</span>
                <span class="gi3__go">Open <x-icon name="arrow" :size="16" /></span>
            </span>
            <span class="gi3__num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
            @if (!empty($t['badge']))<span class="gi3__new">New</span>@endif
        </button>
    @endforeach
</div>
<p class="gi3-empty" id="gi-empty" hidden>No topic matches your search. Try another word, or ask ACE AI below.</p>

@push('after-content')
@include('partials.topic-popups', ['topics' => $topics, 'base' => $base, 'hideGuide' => true])
@endpush
