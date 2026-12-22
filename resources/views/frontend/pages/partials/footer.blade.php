  <footer class="site-footer">
    <div class="site-width">
      <div class="footer-inner">
        <div class="footer-studio">
          <a class="brand" href="{{ route('frontend.home') }}" aria-label="{{ $seo['site_name'] }} home">
            <img class="brand-logo" src="{{ asset('assets/frontend/images/logo-660.png') }}"
                 srcset="{{ asset('assets/frontend/images/logo-440.webp') }} 440w, {{ asset('assets/frontend/images/logo-660.png') }} 660w"
                 sizes="185px" width="660" height="231" loading="lazy" decoding="async" alt="{{ $seo['site_name'] }}">
          </a>
          <p>Aviator Game API, ready-made games and operator tools for gaming platforms.</p>
        </div>
        <nav aria-labelledby="footer-explore-title">
          <h2 id="footer-explore-title">Explore</h2>
          <a href="{{ route('frontend.about') }}">About Us</a>
          <a href="{{ route('frontend.service') }}#integrations">Aviator Game API</a>
          <a href="{{ route('frontend.service') }}#white-label">Ready-Made Game</a>
          <a href="{{ route('frontend.blog.index') }}">Blog</a>
          <a href="{{ route('frontend.faq') }}">FAQ</a>
          <a href="{{ route('frontend.contact') }}">Contact Us</a>
        </nav>
        <nav class="footer-policies" aria-labelledby="footer-legal-title">
          <h2 id="footer-legal-title">Legal</h2>
          @foreach(\App\Models\Page::LEGAL_PAGE_LABELS as $slug => $label)
            @if($legalPage = $legalPages->get($slug))
              <a href="{{ route('frontend.page.show', $slug) }}" @if(request()->routeIs('frontend.page.show') && request()->route('slug') === $slug) aria-current="page" @endif>{{ $legalPage->title }}</a>
            @else
              <span class="footer-policy-label">{{ $label }}</span>
            @endif
          @endforeach
        </nav>
        @php
          $hasContactDetails = $studioContact['phone'] || $studioContact['address'] || $studioContact['website'];
          $hasContactIcons = $studioContact['email'] || $studioContact['social_links'];
        @endphp
        @if($hasContactDetails || $hasContactIcons)
          <section class="footer-contact" id="footer-contact" aria-labelledby="footer-contact-title">
            <h2 id="footer-contact-title">Contact</h2>
            @if($hasContactDetails)
              <dl class="footer-contact-details">
                @if($studioContact['phone'])
                  <div><dt><span class="footer-contact-icon ui-icon icon-phone-call" aria-hidden="true"></span><span>Phone</span></dt><dd><a href="{{ $studioContact['phone_url'] }}">{{ $studioContact['phone'] }}</a></dd></div>
                @endif
                @if($studioContact['address'])
                  <div><dt><span class="footer-contact-icon ui-icon icon-marker" aria-hidden="true"></span><span>Address</span></dt><dd>{{ $studioContact['address'] }}</dd></div>
                @endif
                @if($studioContact['website'])
                  <div><dt><span class="footer-contact-icon ui-icon icon-globe" aria-hidden="true"></span><span>Website</span></dt><dd><a href="{{ $studioContact['website'] }}">{{ parse_url($studioContact['website'], PHP_URL_HOST) }}</a></dd></div>
                @endif
              </dl>
            @endif
            @if($hasContactIcons)
              <div class="footer-social">
                @if($studioContact['email'])
                  <a href="mailto:{{ $studioContact['email'] }}" aria-label="Email the studio"><span class="ui-icon icon-envelope" aria-hidden="true"></span></a>
                @endif
                @foreach($studioContact['social_links'] as $profile)
                  <a href="{{ $profile['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $profile['label'] }}"><span class="ui-icon icon-{{ $profile['icon'] }}" aria-hidden="true"></span></a>
                @endforeach
              </div>
            @endif
          </section>
        @endif
      </div>
      <div class="footer-bottom">
        <small class="footer-credits">© {{ now()->year }} {{ $seo['site_name'] }}</small>
      </div>
    </div>
  </footer>
