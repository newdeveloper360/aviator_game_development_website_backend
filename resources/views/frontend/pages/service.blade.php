@extends('layout.frontend')

@section('title', 'Aviator Services | Game API & Ready-Made Game')
@section('description', 'Compare the Aviator Game API and the ready-made game. See what we deliver, what your team connects and how operators manage the game after launch.')

@php
  // These offerings also supply the Service structured data in the frontend layout.
  $serviceCards = [
    'integrations' => [
        'title' => 'Aviator Game API',
        'description' => 'Add Aviator to your existing gaming platform using a server-side request for a player launch URL.',
        'audience' => 'Platform teams that want to add Aviator to a project they already operate.',
        'deliver' => 'The game API, player-launch integration, API documentation and access to the Operator Control Panel.',
        'connect' => 'Request the launch URL from your server, open it for the signed-in player, map player accounts and connect your wallet actions for balances, bets and payouts.',
        'manage' => 'Your platform remains responsible for accounts and the wallet. Use the panel to monitor rounds and review player and transaction activity.',
    ],
    'white-label' => [
        'title' => 'Ready-Made Aviator Game',
        'description' => 'Use a complete player-facing Aviator game with the game API already connected.',
        'audience' => 'Operators who need the player interface and game API delivered together.',
        'deliver' => 'The player-facing game, including the round display, controls and round history, with the Aviator API already connected and access to the Operator Control Panel.',
        'connect' => 'Confirm where players will open the game and how their accounts and balances will be provided. Platform sign-in or wallet integration may still be needed.',
        'manage' => 'Monitor the game, review player and payout history, and manage game settings and availability from the panel.',
    ],
  ];
@endphp

@section('content')
    <section class="sub-hero page-hero" aria-labelledby="services-title">
      <div class="site-width">
        <h1 id="services-title">
          @if($heroHeading)
            {{ $heroHeading[0] }}
            @isset($heroHeading[1])<span>{{ $heroHeading[1] }}</span>@endisset
          @else
            Aviator integration <span>and game delivery</span>
          @endif
        </h1>
        <p>Compare what each option delivers and what your platform team needs to connect.</p>
      </div>
    </section>
    @if(filled($managedPage?->content))
      <div class="site-width section article-body">{!! $managedPage->content !!}</div>
    @endif
    <section class="site-width section" id="build-options" aria-labelledby="build-options-title">
      <h2 id="build-options-title" data-animate="fadeInDown">Compare the two options</h2>
      <div class="build-options portfolio-comparison">
        @foreach($serviceCards as $id => $card)
          <article class="info-card portfolio-card" id="{{ $id }}" data-animate="{{ $loop->first ? 'fadeInLeft' : 'fadeInRight' }}">
            <h3 @if($id === 'integrations') id="aviator" @endif>{{ $card['title'] }}</h3>
            <p>{{ $card['description'] }}</p>
            <dl class="portfolio-details">
              <dt>Who it’s for</dt><dd>{{ $card['audience'] }}</dd>
              <dt @if($id === 'white-label') id="design" @endif>What we deliver</dt><dd>{{ $card['deliver'] }}</dd>
              <dt>What your team connects</dt><dd>{{ $card['connect'] }}</dd>
              <dt>What you manage after launch</dt><dd>{{ $card['manage'] }}</dd>
            </dl>
          </article>
        @endforeach
      </div>
    </section>

    <section class="home-band" id="analytics" aria-labelledby="operator-title">
      <div class="site-width home-section">
        <div class="feature-intro home-intro">
          <h2 id="operator-title">Operator <span>Control Panel</span></h2>
          <p>Both options include access to the panel for day-to-day game operations.</p>
        </div>
        <dl class="portfolio-grid">
          <div class="info-card portfolio-card" data-animate="fadeInUp"><dt>Live round monitoring</dt><dd>See the current round status and multiplier and review completed round results.</dd></div>
          <div class="info-card portfolio-card" data-animate="fadeInUp"><dt>Player accounts and balances</dt><dd>Look up player accounts and review the balances shown for each account.</dd></div>
          <div class="info-card portfolio-card" data-animate="fadeInUp"><dt>Bet and payout history</dt><dd>Find a player’s bets and payouts and check them against their round results.</dd></div>
          <div class="info-card portfolio-card" data-animate="fadeInUp"><dt>Reporting</dt><dd>Review game activity and use reports to investigate differences in bet and payout records.</dd></div>
          <div class="info-card portfolio-card" data-animate="fadeInUp"><dt>Game settings</dt><dd>Review and manage the game configuration available to your team.</dd></div>
          <div class="info-card portfolio-card" data-animate="fadeInUp"><dt>Maintenance and availability</dt><dd>Check whether the game is available to players and manage its maintenance status.</dd></div>
          <div class="info-card portfolio-card" data-animate="fadeInUp"><dt>API documentation</dt><dd>Open the API documentation from the panel when your integration team needs to check setup details.</dd></div>
        </dl>
      </div>
    </section>

    <section class="site-width section" id="delivery-process" aria-labelledby="delivery-title">
      <h2 id="delivery-title" data-animate="fadeInDown">From setup to launch</h2>
      <ol class="delivery-steps" role="list">
        <li data-animate="fadeIn">
          <img class="delivery-image" src="{{ asset('assets/frontend/images/services/1.webp') }}" width="360" height="360" loading="lazy" decoding="async" alt="">
          <h3>Confirm the setup</h3>
          <p>Choose an option and agree who is responsible for player access, accounts and wallet actions.</p>
        </li>
        <li data-animate="fadeIn">
          <img class="delivery-image" src="{{ asset('assets/frontend/images/services/2.webp') }}" width="360" height="360" loading="lazy" decoding="async" alt="">
          <h3>Connect the platform</h3>
          <p>Set up player launch and the agreed account and wallet connections.</p>
        </li>
        <li id="testing" data-animate="fadeIn">
          <img class="delivery-image" src="{{ asset('assets/frontend/images/services/3.webp') }}" width="360" height="360" loading="lazy" decoding="async" alt="">
          <h3>Test the game</h3>
          <p>Check launch, round display, wallet activity and the records operators see.</p>
        </li>
        <li data-animate="fadeIn">
          <img class="delivery-image" src="{{ asset('assets/frontend/images/services/5.webp') }}" width="360" height="360" loading="lazy" decoding="async" alt="">
          <h3>Prepare for launch</h3>
          <p>Review the test results and hand over the launch checklist to your team.</p>
        </li>
      </ol>
      <p class="section-button"><a class="btn button button-main" href="{{ route('frontend.contact') }}#contact-form">Request a Demo <span class="ui-icon icon-arrow-right" aria-hidden="true"></span></a></p>
    </section>
@endsection
