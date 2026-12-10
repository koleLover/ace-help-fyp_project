@props(['compact' => false])
@php $guide = json_decode(file_get_contents(resource_path('data/guide.json')), true); @endphp
@if ($compact)
<div class="sgc-wrap"><div class="sgc">
    @foreach ($guide['roles'] as $role)
        <article class="sgc__card sgx__card--{{ $role['tone'] }}">
            <div class="sgc__art"><x-sg-art :k="$role['key']" /></div>
            <h4>{{ $role['name'] }}</h4>
            <ol class="sgc__steps">
                @foreach ($role['steps'] as $step)
                    <li><b>{{ $loop->iteration }}</b><span>{{ $step }}</span></li>
                @endforeach
            </ol>
        </article>
    @endforeach
</div></div>
@else
<div class="sgx">
    <svg class="sgx__curves" viewBox="0 0 1200 520" preserveAspectRatio="none" aria-hidden="true">
        <defs>
            <linearGradient id="sgxg" x1="0" x2="1" y1="0" y2="0"><stop offset="0" stop-color="#6fd6a8"/><stop offset=".5" stop-color="#a98cf0"/><stop offset="1" stop-color="#77b3f6"/></linearGradient>
        </defs>
        <path d="M120 150 C 260 70, 360 190, 600 130 S 940 60, 1090 150" fill="none" stroke="url(#sgxg)" stroke-width="3.5" stroke-linecap="round" opacity=".75"/>
        <path d="M0 330 C 220 250, 330 410, 600 330 S 980 240, 1200 320" fill="none" stroke="url(#sgxg)" stroke-width="2" stroke-linecap="round" opacity=".45"/>
    </svg>
    @foreach ($guide['roles'] as $role)
        <article class="sgx__card sgx__card--{{ $role['tone'] }}">
            <div class="sgx__art"><x-sg-art :k="$role['key']" /></div>
            <h3>{{ $role['name'] }}</h3>
            <p class="sgx__tag">{{ $role['tag'] }}</p>
            <ol class="sgx__steps">
                @foreach ($role['steps'] as $step)
                    <li><b>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</b><i></i><span>{{ $step }}</span></li>
                @endforeach
            </ol>
        </article>
    @endforeach
</div>
@endif
