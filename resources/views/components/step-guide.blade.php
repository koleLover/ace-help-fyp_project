@props(['compact' => false])
@php $guide = json_decode(file_get_contents(resource_path('data/guide.json')), true); @endphp
<div class="sg {{ $compact ? 'sg--compact' : '' }}">
    @foreach ($guide['roles'] as $role)
        <div class="sg__col sg__col--{{ $role['color'] }}">
            <span class="sg__head">{{ $role['name'] }}</span>
            <ol class="sg__steps">
                @foreach ($role['steps'] as $step)
                    <li><i></i><span>{{ $step }}</span></li>
                @endforeach
            </ol>
        </div>
    @endforeach
</div>
