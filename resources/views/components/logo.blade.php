@props(['inverse' => false, 'compact' => false])
<a class="brand {{ $inverse ? 'brand--inverse' : '' }} {{ $compact ? 'brand--compact' : '' }}" href="{{ route('home') }}" aria-label="ACE Interactive Journey, go to the homepage" title="Go to homepage">
    <span class="brand__logo">
        <img src="{{ asset('img/ace-logo.png') }}" alt="ACE" />
    </span>
    @unless ($compact)
        <span class="brand__copy">
            <strong>Interactive Journey</strong>
            <small>Your Easiest Digital Cosec Gateway</small>
        </span>
    @endunless
</a>
