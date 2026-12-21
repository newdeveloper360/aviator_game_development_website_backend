@extends('layout.frontend')

@section('title')
Aviator Game Development | Custom &amp; White Label Games
@endsection
@section('description')
Explore custom and white label Aviator games for desktop and mobile, with real-time rounds, wallet integration and an operator dashboard.
@endsection

@section('content')
    <section class="hero" aria-labelledby="hero-title">
      <div class="site-width hero-layout">
        <div class="hero-copy">
          <a class="hero-tag" href="{{ rtrim(url('/'), '/') }}/service#aviator"><span class="tag-dot"></span> Custom &amp; white label Aviator games <span aria-hidden="true">↗</span></a>
          @if(filled($managedPage?->title))
            <h1 id="hero-title">{{ $managedPage->title }}</h1>
          @else
            <h1 id="hero-title">Build your own <span>Aviator game.</span></h1>
          @endif
          <p>We build custom and white label crash games with live rounds, branded screens, wallet integration and an admin panel.</p>
          <div class="hero-actions">
            <a class="btn button button-main hero-start" href="{{ route('frontend.contact') }}#contact-form">Request a Quote</a>
            <button class="watch-button" type="button" data-open="flight-demo" aria-haspopup="dialog" aria-controls="flight-demo"><span class="play-icon" aria-hidden="true">▶</span> Try the Preview</button>
          </div>
          <ul class="hero-features"><li>Custom game builds</li><li>API development</li><li>Full admin panel</li></ul>
        </div>
        <figure class="hero-visual">
          <img class="hero-devices" src="{{ asset('frontend/images/aviator-devices-hero.webp') }}"
               srcset="{{ asset('frontend/images/aviator-devices-hero-640.webp') }} 640w, {{ asset('frontend/images/aviator-devices-hero-960.webp') }} 960w, {{ asset('frontend/images/aviator-devices-hero.webp') }} 1536w"
               sizes="(max-width: 580px) 94vw, (max-width: 740px) 540px, (max-width: 1400px) 57vw, 800px"
               width="1536" height="1024" fetchpriority="high" alt="Desktop and mobile Aviator screens showing the live multiplier and round controls">
          <figcaption class="hero-device-links">
            <a href="{{ rtrim(asset('frontend'), '/') }}/images/aviator-laptop-mockup.png" target="_blank" rel="noopener" aria-label="Open the desktop preview in a new tab">Desktop preview <span aria-hidden="true">↗</span></a>
            <a href="{{ rtrim(asset('frontend'), '/') }}/images/aviator-mobile-screen.png" target="_blank" rel="noopener" aria-label="Open the mobile preview in a new tab">Mobile preview <span aria-hidden="true">↗</span></a>
          </figcaption>
        </figure>
      </div>
    </section>
    @if(filled($managedPage?->content))
      <div class="site-width section article-body">{!! $managedPage->content !!}</div>
    @endif
    <section class="site-width aviator-features" id="aviator-features" aria-labelledby="build-title">
      <div class="feature-capabilities">
        <p>Built for Aviator-style game platforms</p>
        <ul>
          <li><span aria-hidden="true">↗</span> Flight engine</li>
          <li><span aria-hidden="true">◈</span> Game branding</li>
          <li><span aria-hidden="true">◫</span> Player UI</li>
          <li><span aria-hidden="true">⌘</span> Integrations</li>
          <li><span aria-hidden="true">↟</span> Round analytics</li>
          <li><span aria-hidden="true">✓</span> Launch QA</li>
        </ul>
      </div>

      <div class="feature-intro">
        <h2 id="build-title">Aviator <span>on mobile</span></h2>
        <p>Select a marker to see what each control does.</p>
      </div>

      <div class="flight-guide" role="group" aria-label="Explore the mobile player controls">
        <input type="radio" name="flight-control" id="flight-control-history" aria-label="Round history" aria-describedby="flight-tip-history" checked>
        <input type="radio" name="flight-control" id="flight-control-mode" aria-label="Bet and Auto" aria-describedby="flight-tip-mode">
        <input type="radio" name="flight-control" id="flight-control-amount" aria-label="Stake controls" aria-describedby="flight-tip-amount">
        <input type="radio" name="flight-control" id="flight-control-action" aria-label="Round action" aria-describedby="flight-tip-action">
        <div class="flight-guide-phone">
          <div class="flight-guide-screen">
            <img src="{{ rtrim(asset('frontend'), '/') }}/images/aviator-device-reference.webp" width="1536" height="1024" loading="lazy" decoding="async" alt="Aviator phone preview showing a 1.49× multiplier and the player controls">
            <label class="flight-guide-pin guide-history" for="flight-control-history" aria-hidden="true">1</label>
            <label class="flight-guide-pin guide-mode" for="flight-control-mode" aria-hidden="true">2</label>
            <label class="flight-guide-pin guide-amount" for="flight-control-amount" aria-hidden="true">3</label>
            <label class="flight-guide-pin guide-action" for="flight-control-action" aria-hidden="true">4</label>
          </div>
        </div>
        <div class="flight-guide-notes">
          <label class="flight-guide-note guide-history" for="flight-control-history">
            <span class="flight-guide-index" aria-hidden="true">1</span>
            <span><strong>Round history</strong><span id="flight-tip-history">The strip above the chart shows the final multipliers from recent rounds.</span></span>
          </label>
          <label class="flight-guide-note guide-mode" for="flight-control-mode">
            <span class="flight-guide-index" aria-hidden="true">2</span>
            <span><strong>Bet and Auto</strong><span id="flight-tip-mode">Use these tabs to switch between manual entry and automatic settings.</span></span>
          </label>
          <label class="flight-guide-note guide-amount" for="flight-control-amount">
            <span class="flight-guide-index" aria-hidden="true">3</span>
            <span><strong>Stake controls</strong><span id="flight-tip-amount">The minus, plus, and preset buttons adjust the displayed amount.</span></span>
          </label>
          <label class="flight-guide-note guide-action" for="flight-control-action">
            <span class="flight-guide-index" aria-hidden="true">4</span>
            <span><strong>Round action</strong><span id="flight-tip-action">This button changes with the round state. “Betting Closed” means new entries are paused.</span></span>
          </label>
        </div>
      </div>
    </section>

    <section class="home-band" id="studio" aria-labelledby="studio-title">
      <div class="site-width home-section">
        <div class="studio-layout">
          <figure class="studio-laptop">
            <div class="studio-laptop-screen">
              <img src="{{ rtrim(asset('frontend'), '/') }}/images/aviator-studio-laptop.webp" srcset="{{ asset('frontend/images/aviator-studio-laptop-768.webp') }} 768w, {{ asset('frontend/images/aviator-studio-laptop.webp') }} 1536w" sizes="(max-width: 650px) 92vw, (max-width: 900px) 610px, (max-width: 1150px) 50vw, 565px" alt="Laptop showing a desktop Aviator game preview with a red aircraft and a 1.69× multiplier" width="1536" height="1024" loading="lazy" decoding="async">
              <span class="studio-marker studio-marker-activity" aria-hidden="true">1</span>
              <span class="studio-marker studio-marker-multiplier" aria-hidden="true">2</span>
              <span class="studio-marker studio-marker-controls" aria-hidden="true">3</span>
            </div>
            <figcaption>
              <ol class="studio-laptop-notes" role="list">
                <li class="studio-note studio-note-activity">
                  <span class="studio-marker" aria-hidden="true">1</span>
                  <span><strong>Round activity</strong><small>See entries and cash-outs in the side panel.</small></span>
                </li>
                <li class="studio-note studio-note-multiplier">
                  <span class="studio-marker" aria-hidden="true">2</span>
                  <span><strong>Live multiplier</strong><small>Follow the multiplier as the aircraft climbs.</small></span>
                </li>
                <li class="studio-note studio-note-controls">
                  <span class="studio-marker" aria-hidden="true">3</span>
                  <span><strong>Player controls</strong><small>Bet and Auto sit alongside the stake controls.</small></span>
                </li>
              </ol>
            </figcaption>
          </figure>
          <div class="studio-copy">
            <p class="feature-label">About Us</p>
            <h2 id="studio-title">We build flight games <span>around your brand</span></h2>
            <p>Start with the aircraft, controls and round rules. We turn those choices into a playable prototype your team can review on desktop and mobile.</p>
            <ul class="studio-points">
              <li><span aria-hidden="true">↗</span><div><strong>Original aircraft and motion</strong><p>Shape the flight theme, artwork, and animation around your visual identity.</p></div></li>
              <li><span aria-hidden="true">⌘</span><div><strong>Aviator API development</strong><p>Connect player sessions, wallet events, and round updates to your existing platform.</p></div></li>
              <li><span aria-hidden="true">✓</span><div><strong>Admin and player management</strong><p>Manage game settings and user accounts. Review each player’s activity, bet history, and cash-out records.</p></div></li>
            </ul>
            <a class="btn button button-main" href="{{ rtrim(url('/'), '/') }}/about-us">Meet the Studio <span aria-hidden="true">↗</span></a>
          </div>
        </div>
      </div>
    </section>

    <section class="site-width home-section" id="integration-map" aria-labelledby="integration-title">
        <div class="feature-intro home-intro">
          <p class="feature-label">Platform integrations</p>
          <h2 id="integration-title">Connect your Aviator game to <span>your platform</span></h2>
          <p>Our APIs connect the game to your existing player accounts and wallets. Your platform receives round results, cash-outs and settlement updates.</p>
        </div>
      <div class="integration-orbit">
        <div class="orbit-core"><img class="brand-mark" src="{{ rtrim(asset('frontend'), '/') }}/images/favicon-96.png" loading="lazy" width="44" height="44" alt=""><strong>Aviator</strong></div>
        <ul class="orbit-nodes">
          <li><span aria-hidden="true">◎</span> Accounts</li><li><span aria-hidden="true">◫</span> Wallet</li><li><span aria-hidden="true">⌁</span> Game events</li>
          <li><span aria-hidden="true">↟</span> Reporting</li><li><span aria-hidden="true">↺</span> Recovery</li><li><span aria-hidden="true">⌘</span> Sessions</li>
        </ul>
      </div>
      <div class="orbit-notes"><div><strong>Player sessions</strong><span>Sign-in and account handoff</span></div><div><strong>Round updates</strong><span>Live flight state and results</span></div><div><strong>Wallet events</strong><span>Bets, cash-outs, and settlement</span></div></div>
      <div class="site-width section-page-link-wrap"><a class="inline-link section-page-link" href="{{ route('frontend.service') }}#integrations">View platform integrations <span aria-hidden="true">↗</span></a></div>
    </section>

    <section class="flight-film" id="flight-film" aria-labelledby="film-title">
      <video class="flight-film-video" id="flight-reel" muted loop playsinline preload="none" poster="{{ rtrim(asset('frontend'), '/') }}/images/aviator-flight.webp" data-video-src="{{ rtrim(asset('frontend'), '/') }}/images/aviator-flight-loop.webm" aria-hidden="true"></video>
      <div class="site-width flight-film-inner">
        <div class="flight-film-copy">
          <p class="feature-label dark-label">See it in action</p>
          <h2 id="film-title">Watch an Aviator<br>round in flight</h2>
          <p>See how the flight animation, multiplier, and final result fit together in a simulated round.</p>
          <button class="btn button button-film" type="button" data-open="flight-demo" aria-haspopup="dialog" aria-controls="flight-demo">Try the interactive demo <span aria-hidden="true">↗</span></button>
        </div>
        <button class="film-toggle" type="button" data-video-toggle aria-controls="flight-reel" hidden>Play background video</button>
      </div>
    </section>

    <section class="site-width home-section" id="launch-review" aria-labelledby="review-title">
        <div class="feature-intro home-intro">
          <p class="feature-label">Launch review</p>
          <h2 id="review-title">What we test <span>before launch</span></h2>
          <p>Use these checks to review a build with your development and operations teams.</p>
        </div>
      <ul class="review-grid">
        <li class="info-card"><span class="review-mark" aria-hidden="true">✓</span><h3>Round changes</h3><p>The player can tell when entry opens, flight starts, and the result is ready.</p><small>Player experience</small></li>
        <li class="info-card"><span class="review-mark" aria-hidden="true">✓</span><h3>Connection recovery</h3><p>After reconnecting, a player sees the current round and the last confirmed result.</p><small>Round engine</small></li>
        <li class="info-card"><span class="review-mark" aria-hidden="true">✓</span><h3>Mobile readability</h3><p>Multiplier, controls, and history stay readable on a compact screen.</p><small>Interface QA</small></li>
        <li class="info-card"><span class="review-mark" aria-hidden="true">✓</span><h3>Session handoff</h3><p>The game receives the expected account and session context.</p><small>Platform integration</small></li>
        <li class="info-card"><span class="review-mark" aria-hidden="true">✓</span><h3>Player and bet records</h3><p>Operators can review each player’s activity, bets, and cash-outs alongside round results.</p><small>Admin panel</small></li>
        <li class="info-card"><span class="review-mark" aria-hidden="true">✓</span><h3>Launch handover</h3><p>The platform team has the agreed deployment and review checklist.</p><small>Release QA</small></li>
      </ul>
    </section>

    @if($latestBlogs->isNotEmpty())
      <section class="home-band" id="studio-notes" aria-labelledby="notes-title">
        <div class="site-width home-section">
          <div class="feature-intro home-intro">
            <p class="feature-label">From the blog</p>
            <h2 id="notes-title">A closer look at <span>Aviator development</span></h2>
            <p>Explore the engineering decisions behind real-time games and platform integrations.</p>
          </div>
          <div class="card-grid notes-grid">
            @foreach($latestBlogs as $post)
              @include('frontend.pages.partials.blog-card', ['post' => $post, 'articleLink' => false])
            @endforeach
          </div>
          <div class="section-button"><a class="btn button button-outline" href="{{ route('frontend.blog.index') }}">View all articles <span aria-hidden="true">↗</span></a></div>
        </div>
      </section>
    @endif

    @if($faqs->isNotEmpty())
      <section class="site-width home-section home-faq" id="faq" aria-labelledby="faq-title">
        <div class="feature-intro home-intro">
          <p class="feature-label">FAQ</p>
          <h2 id="faq-title">Questions before <span>you launch?</span></h2>
          <p>Compare build options and find out what to include in your Aviator game brief.</p>
        </div>
        <div class="faq faq-home">
          @include('frontend.pages.partials.faq-items', ['questions' => $faqs, 'faqGroup' => 'home-questions'])
        </div>
        <div class="site-width section-page-link-wrap"><a class="inline-link section-page-link" href="{{ route('frontend.faq') }}">Read all development FAQs <span aria-hidden="true">↗</span></a></div>
      </section>
    @endif
@endsection

@section('overlays')
  <dialog id="flight-demo" class="site-dialog" aria-labelledby="demo-title">
    <form method="dialog" class="dialog-close"><button aria-label="Close preview">×</button></form>
    <p class="eyebrow">Studio sandbox</p><h2 id="demo-title">Preview a flight round</h2>
    <p class="dialog-copy">Play a sample round to see how the multiplier and round status update.</p>
    <div class="demo-scene">
      <img src="{{ rtrim(asset('frontend'), '/') }}/images/aviator-flight.webp" alt="" width="1536" height="1024" loading="lazy">
      <strong data-multiplier>1.00×</strong>
    </div>
    <div class="demo-actions"><button class="btn button button-main" type="button" data-launch>Launch round <span aria-hidden="true">↗</span></button><button class="btn button button-outline" type="button" data-stop disabled>End preview</button></div>
    <p class="demo-message" role="status" data-flight-message>Ready to launch. Simulation only.</p>
  </dialog>
@endsection
