@extends('layouts.app')

@section('title', $role['name'].' Dashboard · ACE Interactive Journey')

@section('content')
<div class="dashboard-shell">
    <button class="mobile-menu" type="button" data-mobile-menu aria-label="Open menu">
        <x-icon name="menu" />
    </button>
    <aside class="sidebar">
        <x-logo :inverse="true" :compact="true" />
        <div class="sidebar__label">Digital resources</div>
        <nav class="sidebar__nav" aria-label="Role guide navigation">
            <a href="{{ route('home') }}">
                <x-icon name="home" />
                <span>Home</span>
            </a>
            <a href="{{ route('roles') }}">
                <x-icon name="layers" />
                <span>Explore roles</span>
            </a>
        </nav>
        <div class="sidebar__label">Role dashboards</div>
        <nav class="sidebar__nav" aria-label="Role dashboards">
            @foreach ($roles as $item)
                <a class="{{ $item['slug'] === $role['slug'] ? 'active' : '' }}" href="{{ route('role', $item['slug']) }}">
                    <x-icon :name="$item['capabilities'][0]['icon']" />
                    <span>{{ $item['name'] }}</span>
                    @if ($item['slug'] === $role['slug'])
                        <x-icon name="chevron" :size="17" />
                    @endif
                </a>
            @endforeach
        </nav>
        <nav class="sidebar__nav sidebar__nav--bottom" aria-label="Modules">
            <a href="{{ route('modules.all') }}">
                <x-icon name="folder" />
                <span>Modules</span>
            </a>
        </nav>
        <div class="sidebar__help">
            <span>
                <x-icon name="chat" />
            </span>
            <strong>Need more help?</strong>
            <button type="button" class="sidebar__ask" id="ask-ace-ai">Chat with ACE AI</button>
        </div>
    </aside>

    <main class="dashboard-main">
        <header class="dashboard-topbar">
            <nav class="breadcrumbs breadcrumbs--pill" aria-label="Breadcrumb">
                <a class="breadcrumbs__home" href="{{ route('home') }}">
                    <x-icon name="home" :size="17" />
                    <span>Home</span>
                </a>
                <x-icon name="chevron" :size="14" />
                <a href="{{ route('roles') }}">Explore roles</a>
                <x-icon name="chevron" :size="14" />
                <strong aria-current="page">{{ $role['name'] }}</strong>
            </nav>
            <a class="dash-back" href="{{ route('roles') }}"><x-icon name="arrow" :size="16" /> <span>Back to roles</span></a>
        </header>

        <div class="dashboard-content">
            <section class="role-hero" style="--role-accent: {{ $role['accent'] }}; --role-pale: {{ $role['pale'] }}">
                <div class="role-hero__copy">
                    <span class="role-hero__label">{{ strtoupper($role['name']) }}</span>
                    <h1>
                        Welcome to the
                        <br />
                        <span>{{ $role['name'] }} Dashboard</span>
                    </h1>
                    <p>{{ $role['intro'] }}</p>
                    <div class="role-hero__actions">
                        <a class="button button--primary" href="#responsibilities">
                            View Responsibilities <x-icon name="arrow" :size="18" />
                        </a>
                    </div>
                </div>
                <div class="role-hero__visual">
                    <x-role-hero-art :role="$role['slug']" :accent="$role['accent']" />
                </div>
            </section>

            <section class="responsibilities" id="responsibilities">
                <div class="resp-head">
                    <h2>What a {{ str_replace(' User', '', $role['name']) }} user can focus on</h2>
                    <p>{{ count($role['responsibilities']) }} clear areas, shown without distracting statistics.</p>
                </div>
                <div class="responsibility-grid">
                    @foreach ($role['responsibilities'] as $item)
                        <button type="button" class="responsibility-card" data-open="r{{ $loop->iteration }}">
                            <div class="responsibility-card__top">
                                <span class="responsibility-card__icon" style="background: {{ $role['pale'] }}; color: {{ $role['accent'] }}">
                                    <x-icon :name="$item['icon']" :size="30" />
                                </span>
                                <span class="responsibility-card__number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <h3>{{ $item['title'] }}</h3>
                            <p>{{ $item['description'] }}</p>
                            <span class="responsibility-card__more">See details <x-icon name="arrow" :size="15" /></span>
                            <span class="responsibility-card__line" style="background: {{ $role['accent'] }}"></span>
                        </button>
                    @endforeach
                </div>
            </section>

            @if (! empty($role['workflow']))
                <section class="workflow-section">
                    <div class="section-heading section-heading--compact">
                        <div>
                            <span class="eyebrow">
                                <x-icon name="layers" :size="16" /> Simple workflow
                            </span>
                            <h2>How the journey flows</h2>
                        </div>
                    </div>
                    <div class="workflow">
                        @foreach ($role['workflow'] as $step)
                            <div class="workflow__group">
                                <article class="workflow-step">
                                    <span class="workflow-step__number" style="background: {{ $role['accent'] }}">Step {{ $loop->iteration }}</span>
                                    <span class="workflow-step__icon" style="color: {{ $role['accent'] }}; background: {{ $role['pale'] }}">
                                        <x-icon :name="$step['icon']" :size="32" />
                                    </span>
                                    <h3>{{ $step['title'] }}</h3>
                                    <p>{{ $step['description'] }}</p>
                                </article>
                                @unless ($loop->last)
                                    <span class="workflow__arrow" style="color: {{ $role['accent'] }}">
                                        <x-icon name="arrow" :size="28" />
                                    </span>
                                @endunless
                            </div>
                        @endforeach
                    </div>
                </section>
            @else
                <section class="role-path">
                    <div class="role-path__copy">
                        <span class="eyebrow">
                            <x-icon name="layers" :size="16" /> Connected experience
                        </span>
                        <h2>Keep work structured from overview to follow-up.</h2>
                        <p>
                            Use the four responsibility areas as a visual map. The ACE
                            interface and your account permissions determine the exact
                            actions available.
                        </p>
                    </div>
                    <div class="role-path__steps">
                        @foreach ($role['responsibilities'] as $item)
                            <div class="role-path__step">
                                <span style="color: {{ $role['accent'] }}; background: {{ $role['pale'] }}">
                                    <x-icon :name="$item['icon']" />
                                </span>
                                <strong>{{ $item['title'] }}</strong>
                                @unless ($loop->last)
                                    <x-icon name="arrow" :size="18" />
                                @endunless
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </main>
</div>
@push('after-content')
    <script>
    (function () {
        var b = document.getElementById('ask-ace-ai');
        if (!b) return;
        b.addEventListener('click', function () {
            var t = document.querySelector('#ace-chatbot [data-action="toggle"]');
            if (t) t.click();
        });
    })();
    </script>
    @include('partials.topic-popups', ['topics' => $popups, 'base' => $popBase, 'hideGuide' => true])
@endpush
@endsection
