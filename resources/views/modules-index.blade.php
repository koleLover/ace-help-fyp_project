@extends('layouts.app')

@section('title', 'Modules · ACE Interactive Journey')

@section('content')
<div class="site-shell gi-page">
    <header class="topbar">
        <x-logo />
        <x-topnav active="modules" />
        <a class="button button--primary" href="{{ route('home') }}">Back home <x-icon name="arrow" :size="18" /></a>
    </header>

    <main class="gi gi--wide">
        <section class="gi-hero2 gi-hero2--sm">
            <div class="gi-hero2__copy">
                <span class="gi-hero__tag">Modules</span>
                <h1>Explore ACE Modules</h1>
                <p>Discover our powerful modules and what they can do for you.</p>
            </div>
            <div class="gi-hero2__art"><x-mod-hero-art /></div>
        </section>

        <div class="gi3-grid">
            @foreach ($modules as $m)
                <a class="gi3 gi3--{{ $loop->index % 5 }} gi3--link" href="{{ route('modules', $m['slug']) }}">
                    <span class="gi3__art"><x-mod-art :slug="$m['slug']" /></span>
                    <span class="gi3__body">
                        <strong class="gi3__title">{{ $m['name'] }}</strong>
                        <span class="gi3__tag">{{ $m['blurb'] }}</span>
                        <span class="gi3__go">Explore module <x-icon name="arrow" :size="16" /></span>
                    </span>
                    <span class="gi3__num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                </a>
            @endforeach
        </div>
    </main>

    <footer class="footer">
        <x-logo :inverse="true" />
    </footer>
</div>
@endsection
