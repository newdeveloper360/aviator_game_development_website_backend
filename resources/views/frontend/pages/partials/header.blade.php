<header class="site-header">
    <div class="utility">
      <div class="site-width utility-inner">
        <a href="{{ rtrim(url('/'), '/') }}/contact-us"><span aria-hidden="true">✉</span> Contact the studio</a>
        <span class="utility-studio"><span aria-hidden="true">◈</span> Independent game development studio</span>
        <a class="utility-right" href="{{ route('frontend.home') }}#integration-map">Platform integrations <span aria-hidden="true">↗</span></a>
      </div>
    </div>
    <nav class="site-width main-nav navbar" aria-label="Main navigation">
      <a class="brand" href="{{ route('frontend.home') }}" aria-label="{{ $seo['site_name'] }} home">
        <img class="brand-logo" src="{{ asset('frontend/images/logo-660.png') }}"
             srcset="{{ asset('frontend/images/logo-440.webp') }} 440w, {{ asset('frontend/images/logo-660.png') }} 660w"
             sizes="(max-width: 900px) 176px, 220px" width="660" height="231" alt="{{ $seo['site_name'] }}">
      </a>
      <button class="menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false" aria-controls="nav-links"><span></span><span></span><span></span></button>
      <div class="nav-links" id="nav-links">
        <a href="{{ rtrim(url('/'), '/') }}/" @if(request()->routeIs('frontend.home')) aria-current="page" @endif>Home</a>
        <a href="{{ rtrim(url('/'), '/') }}/about-us" @if(request()->routeIs('frontend.about')) aria-current="page" @endif>About</a>
        <a href="{{ route('frontend.service') }}" @if(request()->routeIs('frontend.service')) aria-current="page" @endif>Services</a>
        <a href="{{ rtrim(url('/'), '/') }}/team" @if(request()->routeIs('frontend.team')) aria-current="page" @endif>Team</a>
        <a href="{{ rtrim(url('/'), '/') }}/blog" @if(request()->routeIs('frontend.blog.*')) aria-current="page" @endif>Blog</a>
        <a href="{{ rtrim(url('/'), '/') }}/contact-us" @if(request()->routeIs('frontend.contact*')) aria-current="page" @endif>Contact</a>
        <a class="btn button button-main nav-cta" href="{{ route('frontend.contact') }}#contact-form">Get a Demo</a>
      </div>
    </nav>
  </header>
