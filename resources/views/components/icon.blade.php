@props(['name', 'size' => 24])
<svg aria-hidden="true" class="icon" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! config('ace.icons')[$name] ?? '' !!}</svg>
