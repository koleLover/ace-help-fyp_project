@extends('layouts.app')

@section('content')
<div class="site-shell">
    <header class="topbar">
        <x-logo />
        <x-topnav active="home" />
        <a class="button button--primary" href="{{ route('roles') }}">Get started <x-icon name="arrow" :size="18" /></a>
    </header>

    <main>
        <section class="hero">
            <div class="hero__curve">
                <div class="hero__copy">
                    <span class="eyebrow eyebrow--light">
                        <x-icon name="spark" :size="16" /> Your Easiest Digital Cosec Gateway
                    </span>
                    <h1>
                        <span class="hero__instrument-title">Enhanced Context-Aware</span>
                        <br />
                        <span class="hero__instrument-title">ACE Interactive Journey</span>
                    </h1>
                    <p>
                        Understand the system. Discover your role. Navigate ACE with confidence.
                    </p>
                    <div class="hero__actions">
                        <a class="button button--light" href="#features">Explore ACE <x-icon name="arrow" :size="18" /></a>
                    </div>
                </div>
            </div>
            <div class="hero__visual hero__visual--art">
                <x-hero-art />
            </div>
        </section>

        <section class="ft" id="features">
            <div class="ft-hero">
                <div class="ft-hero__copy">
                    <span class="ft-pill"><x-icon name="spark" :size="15" /> WHAT ACE CAN DO</span>
                    <h2>Everything for your company secretarial work</h2>
                    <p>Pick a feature to read the short guide. Each one opens in a clear step-by-step window.</p>
                    <span class="ft-bar" aria-hidden="true"></span>
                </div>
                <div class="ft-hero__art"><x-feat-hero-art /></div>
            </div>

            <div class="gi3-grid ft-grid">
                @foreach ([
                    ['ekyc', 'e-KYC', 'Know your customer procedures.', route('modules', 'e-kyc'), 'gi3--5'],
                    ['esign', 'Director e-Signature', 'Directors may sign online.', route('general') . '#esign', 'gi3--1'],
                    ['shares', 'Shares and Certificates', 'Allot, transfer and issue share certs instantly.', route('general') . '#shares', 'gi3--2'],
                    ['templates', 'Templates', 'Write once, use for every client.', route('general') . '#templates', 'gi3--0'],
                    ['ezopt', 'EzOpt', 'Buy, sell and transfer clients.', route('modules', 'ezopt'), 'gi3--4'],
                    ['einvoice', 'e-Invoice', 'Subscribe and issue e-Invoices.', route('modules', 'e-invoice'), 'gi3--3'],
                ] as $f)
                    <a class="gi3 {{ $f[4] }} gi3--link" href="{{ $f[3] }}">
                        <span class="gi3__art"><x-feat-art :k="$f[0]" /></span>
                        <span class="gi3__body">
                            <strong class="gi3__title">{{ $f[1] }}</strong>
                            <span class="gi3__tag">{{ $f[2] }}</span>
                            <span class="gi3__go">Learn more <x-icon name="arrow" :size="16" /></span>
                        </span>
                    </a>
                @endforeach
            </div>

            <div class="ft-promo">
                <span class="ft-promo__shield"><x-icon name="shield" :size="38" /></span>
                <strong class="ft-promo__text">Make company secretarial work simpler with ACE</strong>
                <svg class="ft-promo__city" viewBox="0 0 360 110" aria-hidden="true" preserveAspectRatio="xMaxYMax meet">
                    <g fill="#fff" opacity=".22">
                        <rect x="10" y="70" width="26" height="40"/><rect x="42" y="54" width="22" height="56"/><rect x="70" y="78" width="30" height="32"/>
                        <rect x="108" y="40" width="26" height="70"/><rect x="140" y="62" width="20" height="48"/><rect x="166" y="24" width="18" height="86"/>
                        <polygon points="175,2 182,24 168,24"/><rect x="190" y="50" width="28" height="60"/><rect x="224" y="68" width="24" height="42"/>
                        <rect x="254" y="36" width="24" height="74"/><rect x="284" y="58" width="30" height="52"/><rect x="320" y="76" width="30" height="34"/>
                    </g>
                </svg>
                <a class="ft-promo__btn" href="{{ route('modules.all') }}">Explore more features <x-icon name="arrow" :size="18" /></a>
            </div>
        </section>

        <section class="sg-home" id="step-guide">
            <div class="sg-home__head">
                <span class="ft-pill"><x-icon name="layers" :size="15" /> STEP BY STEP</span>
                <h2>A step by step guide for ACE</h2>
                <p>Find the first steps for your role, in the order to follow them.</p>
            </div>
            <x-step-guide />
        </section>

        <section class="pp" id="popular">
            <div class="pp__intro">
                <span class="eyebrow eyebrow--light"><x-icon name="spark" :size="16" /> Popular topics</span>
                <h2>Start with what people ask most.</h2>
                <p>Jump straight to the guides and videos new ACE users open first.</p>
                <div class="pp__actions">
                    <a class="button button--light" href="{{ route('general') }}">All guides <x-icon name="arrow" :size="18" /></a>
                    <a class="pp__link" href="{{ route('videos') }}">All videos <x-icon name="arrow" :size="16" /></a>
                </div>
            </div>
            <div class="pp__grid">
                @foreach ([
                    ['Activating an account: it starts with the Firm', 'Guide', 'check', route('general') . '#activate-account'],
                    ['Security: MFA and 2FA', 'Guide', 'shield', route('general') . '#mfa'],
                    ['Subscription packages', 'Guide', 'subscription', route('general') . '#packages'],
                    ['Templates', 'Guide', 'clipboard', route('general') . '#templates'],
                    ['Certified True Copy', 'Guide', 'review', route('general') . '#ctc'],
                    ['e-KYC', 'Video', 'person', route('videos') . '#cosec'],
                ] as $p)
                    <a class="pp__card" href="{{ $p[3] }}">
                        <span class="pp__icon"><x-icon :name="$p[2]" :size="22" /></span>
                        <span class="pp__text">
                            <small>{{ $p[1] }}</small>
                            <strong>{{ $p[0] }}</strong>
                        </span>
                        <x-icon name="arrow" :size="18" />
                    </a>
                @endforeach
            </div>
        </section>

        <section class="rc">
            <div>
                <h2>Not sure which role is yours?</h2>
                <p>Firm, Cosec, Assistant or Director: each role has its own guide with what that person does in ACE.</p>
            </div>
            <a class="button button--light" href="{{ route('roles') }}">Explore the roles <x-icon name="arrow" :size="18" /></a>
        </section>
    </main>

    <footer class="footer">
        <x-logo :inverse="true" />
    </footer>
</div>
@endsection
