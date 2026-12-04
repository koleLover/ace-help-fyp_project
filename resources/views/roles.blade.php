@extends('layouts.app')

@section('title', 'Explore roles · ACE Interactive Journey')

@section('content')
<div class="site-shell">
    <header class="topbar">
        <x-logo />
        <x-topnav active="roles" />
        <a class="button button--primary" href="{{ route('home') }}">Back home <x-icon name="arrow" :size="18" /></a>
    </header>

    <main class="gi gi--wide">
        <section class="gi-hero2 gi-hero2--sm">
            <div class="gi-hero2__copy">
                <span class="gi-hero__tag">Explore roles</span>
                <h1>Discover Your Role in ACE</h1>
                <p>Explore the different roles in ACE and understand the responsibilities, tools and functions available to each user.</p>
            </div>
            <div class="gi-hero2__art"><x-roles-hero-art /></div>
        </section>

        <section class="rl-grid" aria-label="Roles">
            @foreach ($roles as $role)
                <article class="rl" style="--a: {{ $role['accent'] }}; --p: {{ $role['pale'] }}">
                    <div class="rl__art">
                        <x-person :role="$role['slug']" :compact="true" />
                        <span class="rl__num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="rl__body">
                        <span class="rl__eyebrow">{{ $role['eyebrow'] }}</span>
                        <h3>{{ $role['name'] }}</h3>
                        <strong class="rl__phrase">{{ $role['phrase'] }}</strong>
                        <p>{{ $role['description'] }}</p>
                        <div class="rl__icons" aria-label="{{ $role['name'] }} areas">
                            @foreach ($role['capabilities'] as $capability)
                                <span title="{{ $capability['label'] }}"><x-icon :name="$capability['icon']" :size="18" /></span>
                            @endforeach
                        </div>
                        <a class="rl__btn" href="{{ route('role', $role['slug']) }}">
                            Explore Role <x-icon name="arrow" :size="16" />
                        </a>
                    </div>
                </article>
            @endforeach
        </section>
    </main>

    <footer class="footer">
        <x-logo :inverse="true" />
    </footer>
</div>
@endsection
