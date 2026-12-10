@props(['active' => 'home', 'home' => false])
@php
    $modFile = resource_path('data/modules.json');
    $modules = is_file($modFile) ? (json_decode(file_get_contents($modFile), true)['modules'] ?? []) : [];
@endphp
<button type="button" class="nav-toggle" data-nav-toggle aria-label="Toggle menu" aria-expanded="false"><span></span></button>
<nav class="topbar__nav" aria-label="Main navigation">
    <a class="nav-link {{ $active === 'home' ? 'nav-link--active' : '' }}" href="{{ route('home') }}">Home</a>
    <a class="nav-link {{ $active === 'general' ? 'nav-link--active' : '' }}" href="{{ route('general') }}">General Info</a>
    <a class="nav-link {{ $active === 'roles' ? 'nav-link--active' : '' }}" href="{{ route('roles') }}">Explore roles</a>
    @if ($modules)
        <div class="nav-drop" data-nav-drop>
            <button type="button" class="nav-link nav-drop__btn {{ $active === 'modules' ? 'nav-link--active' : '' }}" aria-haspopup="true" aria-expanded="false">
                Modules <x-icon name="chevron" :size="14" />
            </button>
            <div class="nav-drop__menu" role="menu">
                <a role="menuitem" href="{{ route('modules.all') }}">
                    <span><x-icon name="layers" :size="18" /></span>
                    <strong>All modules</strong>
                </a>
                @foreach ($modules as $m)
                    <a role="menuitem" href="{{ route('modules', $m['slug']) }}">
                        <span><x-icon :name="$m['icon']" :size="18" /></span>
                        <strong>{{ $m['name'] }}</strong>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
    <a class="nav-link {{ $active === 'videos' ? 'nav-link--active' : '' }}" href="{{ route('videos') }}">Videos</a>
</nav>
