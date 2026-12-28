@extends('layout.frontend')

@section('title', 'Aviator Game API & Ready-Made Game')
@section('description', 'Integrate the Aviator Game API or launch a ready-made game. Compare setup options and see what your team can manage in the Operator Control Panel.')

@section('content')
    <section class="hero" aria-labelledby="hero-title">
      <div class="site-width hero-layout portfolio-hero">
        <div class="hero-copy">
          <h1 id="hero-title">Aviator Game API <span>&amp; Ready-Made Game</span></h1>
          <p>Integrate Aviator into your existing gaming platform or start with a complete player-facing game with the API already connected.</p>
          <div class="hero-actions"><a class="btn button button-main hero-start" href="#offerings">Compare your options</a></div>
        </div>
        <figure class="hero-visual">
          <img class="hero-devices" src="{{ asset('assets/frontend/images/aviator-devices-hero.webp') }}"
               srcset="{{ asset('assets/frontend/images/aviator-devices-hero-640.webp') }} 640w, {{ asset('assets/frontend/images/aviator-devices-hero-960.webp') }} 960w, {{ asset('assets/frontend/images/aviator-devices-hero.webp') }} 1536w"
               sizes="(max-width: 580px) 94vw, (max-width: 740px) 540px, (max-width: 1400px) 57vw, 800px"
               width="1536" height="1024" fetchpriority="high" alt="Aviator game screens on a laptop and phone">
        </figure>
      </div>
    </section>

    <section class="site-width home-section" id="offerings" aria-labelledby="offerings-title">
      <div class="feature-intro home-intro"><h2 id="offerings-title" data-animate="fadeInDown">Two ways to <span>add Aviator</span></h2></div>
      <div class="build-options">
        <article class="info-card portfolio-card" data-animate="fadeInLeft">
          <h3>Aviator Game API</h3>
          <p>Use your existing platform. Your team adds the player launch step and connects its account and wallet setup.</p>
          <a class="inline-link" href="{{ route('frontend.service') }}#integrations">Explore the Aviator Game API <span class="ui-icon icon-arrow-right" aria-hidden="true"></span></a>
        </article>
        <article class="info-card portfolio-card" data-animate="fadeInRight">
          <h3>Ready-Made Aviator Game</h3>
          <p>Start with the complete player interface and game API already connected. We confirm the launch, account and wallet setup your platform still needs.</p>
          <a class="inline-link" href="{{ route('frontend.service') }}#white-label">Explore the ready-made game <span class="ui-icon icon-arrow-right" aria-hidden="true"></span></a>
        </article>
      </div>
    </section>


    <section class="flight-film" id="flight-film" aria-labelledby="film-title">
      <div class="site-width flight-film-inner">
        <div class="flight-film-copy" data-animate="fadeInLeft">
          <p class="feature-label dark-label">Simulated round</p>
          <h2 id="film-title">Aviator game <br>preview</h2>
          <p>Follow the multiplier from takeoff to the final result.</p>
          <button class="btn button button-film" type="button" data-open="flight-demo" aria-haspopup="dialog" aria-controls="flight-demo">Try the interactive demo <span class="ui-icon icon-arrow-right" aria-hidden="true"></span></button>
        </div>
        <div class="flight-film-media" aria-hidden="true"></div>
      </div>
    </section>

    <section class="home-band" id="studio" aria-labelledby="studio-title">
      <div class="site-width home-section">
        <div class="feature-intro home-intro"><h2 id="studio-title">Operator <span>Control Panel</span></h2></div>
        <dl class="portfolio-grid">
          <div class="info-card portfolio-card" data-animate="fadeInUp"><dt>Live rounds</dt><dd>Follow the current round, live multiplier and final result.</dd></div>
          <div class="info-card portfolio-card" data-animate="fadeInUp"><dt>Players and payouts</dt><dd>Review player accounts, balances, bets and payouts.</dd></div>
          <div class="info-card portfolio-card" data-animate="fadeInUp"><dt>Game operations</dt><dd>Review reports, manage game settings and availability, and access API documentation.</dd></div>
        </dl>
        <p class="section-button"><a class="inline-link" href="{{ route('frontend.service') }}#analytics">See all operator controls <span class="ui-icon icon-arrow-right" aria-hidden="true"></span></a></p>
      </div>
    </section>

    <section class="site-width home-section" id="integration-map" aria-labelledby="integration-title">
      <div class="feature-intro home-intro">
        <h2 id="integration-title">How a player <span>opens the game</span></h2>
        <p>During setup, your team maps player accounts and connects wallet actions such as balance checks, bets and payouts.</p>
      </div>
      <ol class="portfolio-grid launch-flow">
        <li class="info-card portfolio-card" data-animate="fadeInUp"><h3>Request a launch URL</h3><p>Your platform server requests a game launch URL for the signed-in player.</p></li>
        <li class="info-card portfolio-card" data-animate="fadeInUp"><h3>Open Aviator</h3><p>Your platform opens the returned link so the player can enter the game.</p></li>
        <li class="info-card portfolio-card" data-animate="fadeInUp"><h3>Use the connected wallet</h3><p>The game uses the player account and wallet your team connected to handle balance and round activity.</p></li>
      </ol>
      <p class="section-button"><a class="btn button button-main" href="{{ route('frontend.contact') }}#contact-form">Request a Demo <span class="ui-icon icon-arrow-right" aria-hidden="true"></span></a></p>
    </section>

    @if(filled($managedPage?->content))
      <div class="site-width section article-body">{!! $managedPage->content !!}</div>
    @endif


    <section class="site-width aviator-features" id="aviator-features" aria-labelledby="build-title">
      <div class="feature-intro home-intro">
        <h2 id="build-title">Aviator <span>on mobile</span></h2>
        <p>Select a marker to explore the controls in this sample mobile layout.</p>
      </div>

      <div class="flight-guide" role="group" aria-label="Explore the mobile player controls">
        <input type="radio" name="flight-control" id="flight-control-history" aria-label="Round history" aria-describedby="flight-tip-history" checked>
        <input type="radio" name="flight-control" id="flight-control-mode" aria-label="Bet and Auto" aria-describedby="flight-tip-mode">
        <input type="radio" name="flight-control" id="flight-control-amount" aria-label="Stake controls" aria-describedby="flight-tip-amount">
        <input type="radio" name="flight-control" id="flight-control-action" aria-label="Round action" aria-describedby="flight-tip-action">
        <div class="flight-guide-phone" data-animate="fadeIn">
          <div class="flight-guide-screen">
            <img class="flight-guide-image" src="{{ asset('assets/frontend/images/aviator-device-reference.webp') }}" width="1536" height="1024" loading="lazy" decoding="async" alt="Aviator mobile game showing the multiplier and player controls">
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
            <span><strong>Stake controls</strong><span id="flight-tip-amount">The minus and plus buttons adjust the selected amount.</span></span>
          </label>
          <label class="flight-guide-note guide-action" for="flight-control-action">
            <span class="flight-guide-index" aria-hidden="true">4</span>
            <span><strong>Round action</strong><span id="flight-tip-action">This button changes with the round state. “Betting Closed” means new entries are paused.</span></span>
          </label>
        </div>
      </div>
    </section>

    <section class="site-width home-section" id="launch-review" aria-labelledby="review-title">
      <div class="feature-intro home-intro">
        <h2 id="review-title">What we test <span>before launch</span></h2>
      </div>
      <ul class="review-grid">
        <li class="info-card" data-animate="fadeInUp">
          <span class="review-mark ui-icon icon-smartphone-solid" aria-hidden="true"></span>
          <h3>Mobile experience</h3>
          <p>We check that players can read the multiplier and easily tap the controls on a phone.</p>
        </li>
        <li class="info-card" data-animate="fadeInUp">
          <span class="review-mark ui-icon icon-file-invoice-solid" aria-hidden="true"></span>
          <h3>Player &amp; bet history</h3>
          <p>We verify that operators can find each player’s bets and cash-outs and match them to the right round.</p>
        </li>
      </ul>
    </section>

    @if($latestBlogs->isNotEmpty())
      <section class="home-band" id="studio-notes" aria-labelledby="notes-title">
        <div class="site-width home-section">
          <div class="feature-intro home-intro">
            <h2 id="notes-title">Latest <span>articles</span></h2>
            <p>Read about player launch, wallet integration and game operations.</p>
          </div>
          <div class="card-grid notes-grid">
            @foreach($latestBlogs as $post)
              @include('frontend.pages.partials.blog-card', ['post' => $post, 'articleLink' => false])
            @endforeach
          </div>
          <div class="section-button"><a class="btn button button-outline" href="{{ route('frontend.blog.index') }}">View all articles <span class="ui-icon icon-arrow-right" aria-hidden="true"></span></a></div>
        </div>
      </section>
    @endif

    @if($faqs->isNotEmpty())
      <section class="site-width home-section home-faq" id="faq" aria-labelledby="faq-title">
        <div class="feature-intro home-intro">
          <h2 id="faq-title">Frequently asked <span>questions</span></h2>
          <p>Answers for teams planning an Aviator integration or game launch.</p>
        </div>
        <div class="faq faq-home">
          @include('frontend.pages.partials.faq-items', ['questions' => $faqs, 'faqGroup' => 'home-questions'])
        </div>
        <div class="site-width section-page-link-wrap"><a class="inline-link section-page-link" href="{{ route('frontend.faq') }}">View all FAQs <span class="ui-icon icon-arrow-right" aria-hidden="true"></span></a></div>
      </section>
    @endif
@endsection

@section('overlays')
  <dialog id="flight-demo" class="site-dialog" aria-labelledby="demo-title">
    <form method="dialog" class="dialog-close"><button aria-label="Close preview"><span class="ui-icon icon-cross" aria-hidden="true"></span></button></form>
    <p class="eyebrow">Studio sandbox</p><h2 id="demo-title">Preview a flight round</h2>
    <p class="dialog-copy">Play a sample round to see how the multiplier and round status update.</p>
    <div class="demo-scene">
      <img src="{{ rtrim(asset('assets/frontend'), '/') }}/images/aviator-flight.webp" alt="" width="1536" height="1024" loading="lazy">
      <strong data-multiplier>1.00×</strong>
    </div>
    <div class="demo-actions"><button class="btn button button-main" type="button" data-launch>Launch round <span class="ui-icon icon-rocket" aria-hidden="true"></span></button><button class="btn button button-outline" type="button" data-stop disabled>End preview</button></div>
    <p class="demo-message" role="status" data-flight-message>Ready to launch. Simulation only.</p>
  </dialog>
@endsection
