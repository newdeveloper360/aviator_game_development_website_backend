<nav class="navbar navbar-expand-lg mdk-navbar fixed-top" aria-label="Primary navigation" id="mdk-main-nav">
    <div class="container">
        <a class="mdk-navbar-brand text-decoration-none align-items-center" href="{{ route('frontend.home') }}">
            <img src="{{ asset('logo.png') }}" alt="{{ $seo['site_name'] ?? config('app.name') }}" class="mdk-navbar-logo" width="44" height="44" decoding="async">
            <span class="mdk-navbar-brand-text d-flex flex-column">
                <span class="mdk-navbar-title">{{ $globalSetting?->company_name ?? config('app.name') }}</span>
                <span class="mdk-navbar-tagline">CUSTOM AVIATOR GAMES</span>
            </span>
        </a>
        <button class="navbar-toggler mdk-navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mdkNavbarCollapse" aria-controls="mdkNavbarCollapse" aria-expanded="false" aria-label="Toggle menu">
            <i class="bi bi-list fs-2" aria-hidden="true"></i>
        </button>
        <div class="collapse navbar-collapse" id="mdkNavbarCollapse">
            <ul class="navbar-nav ms-lg-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-1 mdk-navbar-nav">
                <li class="nav-item">
                    <a class="nav-link mdk-nav-link {{ request()->routeIs('frontend.home') ? 'active' : '' }}" href="{{ route('frontend.home') }}" @if(request()->routeIs('frontend.home')) aria-current="page" @endif>Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link mdk-nav-link {{ request()->routeIs('frontend.about') ? 'active' : '' }}" href="{{ route('frontend.about') }}" @if(request()->routeIs('frontend.about')) aria-current="page" @endif>About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link mdk-nav-link {{ request()->routeIs('frontend.service') ? 'active' : '' }}" href="{{ route('frontend.service') }}" @if(request()->routeIs('frontend.service')) aria-current="page" @endif>Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link mdk-nav-link {{ request()->routeIs('frontend.blog.*') ? 'active' : '' }}" href="{{ route('frontend.blog.index') }}" @if(request()->routeIs('frontend.blog.*')) aria-current="page" @endif>Blog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link mdk-nav-link {{ request()->routeIs('frontend.faq') ? 'active' : '' }}" href="{{ route('frontend.faq') }}" @if(request()->routeIs('frontend.faq')) aria-current="page" @endif>FAQ</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link mdk-nav-link {{ request()->routeIs('frontend.contact*') ? 'active' : '' }}" href="{{ route('frontend.contact') }}" @if(request()->routeIs('frontend.contact*')) aria-current="page" @endif>Contact</a>
                </li>
            </ul>
            <div class="ms-lg-3 mt-3 mt-lg-0">
                <a class="btn mdk-btn-get-started w-100 w-lg-auto" href="{{ route('frontend.contact') }}">Get Started</a>
            </div>
        </div>
    </div>
</nav>
