  <footer class="site-footer">
    <div class="site-width">
      <div class="footer-inner">
        <div class="footer-studio">
          <a class="brand" href="{{ route('frontend.home') }}" aria-label="{{ $seo['site_name'] }} home">
            <img class="brand-logo" src="{{ asset('frontend/images/logo-660.png') }}"
                 srcset="{{ asset('frontend/images/logo-440.webp') }} 440w, {{ asset('frontend/images/logo-660.png') }} 660w"
                 sizes="185px" width="660" height="231" loading="lazy" decoding="async" alt="{{ $seo['site_name'] }}">
          </a>
          <p>We build Aviator-style games, player interfaces and APIs for gaming platforms.</p>
          <div class="footer-project"><h2>Have a game in mind?</h2><a class="btn button button-main" href="{{ route('frontend.contact') }}#contact-form">Start a project <span aria-hidden="true">↗</span></a></div>
        </div>
        <nav aria-labelledby="footer-explore-title">
          <h2 id="footer-explore-title">Explore</h2>
          <a href="{{ route('frontend.home') }}">Home</a>
          <a href="{{ route('frontend.about') }}">About Us</a>
          <a href="{{ route('frontend.service') }}">Services</a>
          <a href="{{ route('frontend.team') }}">Team</a>
          <a href="{{ route('frontend.blog.index') }}">Blog</a>
          <a href="{{ route('frontend.faq') }}">FAQ</a>
          <a href="{{ route('frontend.contact') }}">Contact Us</a>
        </nav>
        <nav class="footer-policies" aria-labelledby="footer-legal-title">
          <h2 id="footer-legal-title">Legal</h2>
          @foreach(\App\Models\Page::LEGAL_PAGE_LABELS as $slug => $label)
            <a href="{{ route('frontend.page.show', $slug) }}" @if(request()->routeIs('frontend.page.show') && request()->route('slug') === $slug) aria-current="page" @endif>{{ $legalPages->get($slug)?->title ?? $label }}</a>
          @endforeach
        </nav>
        @php($hasContactDetails = $studioContact['email'] || $studioContact['phone'] || $studioContact['address'] || $studioContact['website'])
        @if($hasContactDetails || $studioContact['social_links'])
          <section class="footer-contact" id="footer-contact" aria-labelledby="footer-contact-title">
            <h2 id="footer-contact-title">Contact</h2>
            @if($hasContactDetails)
              <dl class="footer-contact-details">
                @if($studioContact['email'])
                  <div><dt><i class="bi bi-envelope" aria-hidden="true"></i><span>Email</span></dt><dd><a href="mailto:{{ $studioContact['email'] }}">{{ $studioContact['email'] }}</a></dd></div>
                @endif
                @if($studioContact['phone'])
                  <div><dt><i class="bi bi-telephone" aria-hidden="true"></i><span>Phone</span></dt><dd><a href="{{ $studioContact['phone_url'] }}">{{ $studioContact['phone'] }}</a></dd></div>
                @endif
                @if($studioContact['address'])
                  <div><dt><i class="bi bi-geo-alt" aria-hidden="true"></i><span>Address</span></dt><dd>{{ $studioContact['address'] }}</dd></div>
                @endif
                @if($studioContact['website'])
                  <div><dt><i class="bi bi-globe2" aria-hidden="true"></i><span>Website</span></dt><dd><a href="{{ $studioContact['website'] }}">{{ parse_url($studioContact['website'], PHP_URL_HOST) }}</a></dd></div>
                @endif
              </dl>
            @endif
            @if($studioContact['social_links'])
              <div class="footer-social" aria-label="Social profiles">
                @foreach($studioContact['social_links'] as $profile)
                  <a href="{{ $profile['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $profile['label'] }}"><i class="bi bi-{{ $profile['icon'] }}" aria-hidden="true"></i></a>
                @endforeach
              </div>
            @endif
          </section>
        @endif
      </div>
      <div class="footer-bottom"><small>© {{ now()->year }} {{ $seo['site_name'] }}</small><a href="#main">Back to main content ↑</a></div>
    </div>
  </footer>
