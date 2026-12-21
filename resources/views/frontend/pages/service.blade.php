@extends('layout.frontend')

@section('title')
White Label Aviator Games &amp; API Integration Services
@endsection
@section('description')
Compare custom and white label Aviator game development services, from player interface design and wallet APIs to admin reporting and launch testing.
@endsection

@php
  // The visible cards and their Service markup share the same copy.
  $serviceCards = [
    'aviator' => [
        'icon' => '↗', 'title' => 'Custom Aviator Game Development',
        'description' => 'Define when players can enter a round, how the multiplier appears and what the history shows. We build the round engine and flight sequence around those rules.',
        'link' => 'Plan a custom game',
    ],
    'design' => [
        'icon' => '◫', 'title' => 'Player Interface Design',
        'description' => 'Keep the multiplier, entry controls and round history easy to read on a phone. Review the same flow on desktop before approving the design.',
        'link' => 'Discuss the player interface',
    ],
    'integrations' => [
        'icon' => '⌘', 'title' => 'Aviator API Integration',
        'description' => 'Connect sign-in and wallet events to your platform. Map each bet, cash-out and settlement to a player session and round ID.',
        'link' => 'Scope an API integration',
    ],
    'white-label' => [
        'icon' => '◈', 'title' => 'White Label Aviator Games',
        'description' => 'Start with a configurable game. Apply your logo, aircraft artwork, colors and language options, then connect your platform.',
        'link' => 'Discuss white label options',
    ],
    'analytics' => [
        'icon' => '↟', 'title' => 'Admin Panel and Reporting',
        'description' => 'Manage game settings and accounts. Use a player’s history to compare bets and cash-outs with the result of each round.',
        'link' => 'Plan operator reports',
    ],
    'testing' => [
        'icon' => '✓', 'title' => 'Game Testing and Launch',
        'description' => 'Check how the game handles a lost connection, a late entry or a return to an active round. Review the results before deployment.',
        'link' => 'Discuss launch testing',
    ],
  ];
@endphp

@section('content')
    <section class="sub-hero page-hero" aria-labelledby="services-title">
      <div class="site-width">
        <p class="eyebrow">Development services</p>
        <h1 id="services-title">
          @if($heroHeading)
            {{ $heroHeading[0] }}
            @isset($heroHeading[1])
              <span>{{ $heroHeading[1] }}</span>
            @endisset
          @else
            Custom Aviator games <span>built for your platform</span>
          @endif
        </h1>
        <p>Choose a custom build, a white label setup, or focused work on your player interface, platform API, or operator dashboard.</p>
      </div>
    </section>
    @if(filled($managedPage?->content))
      <div class="site-width section article-body">{!! $managedPage->content !!}</div>
    @endif
    <section class="site-width section" aria-label="Services"><div class="card-grid">
      @foreach($serviceCards as $serviceId => $serviceCard)
        <article class="info-card" id="{{ $serviceId }}">
          <span class="card-symbol" aria-hidden="true">{{ $serviceCard['icon'] }}</span>
          <h2>{{ $serviceCard['title'] }}</h2>
          <p>{{ $serviceCard['description'] }}</p>
          <a class="inline-link" href="{{ route('frontend.contact') }}#contact-form">{{ $serviceCard['link'] }} <span aria-hidden="true">↗</span></a>
        </article>
      @endforeach
    </div></section>
    <section class="site-width section section-tight" id="build-options" aria-labelledby="build-options-title">
      <p class="eyebrow">Build options</p>
      <h2 id="build-options-title">Which build fits your project?</h2>
      <div class="build-options">
        <article class="info-card"><h3>Custom Aviator game</h3><p>Choose a custom build if your rules, player journey or operator tools need to work differently from a standard flight game.</p><a class="inline-link" href="{{ route('frontend.contact') }}#contact-form">Discuss a custom build ↗</a></article>
        <article class="info-card"><h3>White label setup</h3><p>Choose white label if the existing round flow fits your needs and the main work is branding, configuration and integration.</p><a class="inline-link" href="{{ route('frontend.contact') }}#contact-form">Discuss white label ↗</a></article>
      </div>
    </section>
    <section class="site-width section section-tight" id="delivery-process"><p class="eyebrow">Delivery process</p><h2>How we develop and test your game</h2><ol class="steps"><li><strong>Scope</strong><span>Agree on the build type, round rules, and interfaces.</span></li><li><strong>Prototype</strong><span>Review aircraft artwork and a playable round.</span></li><li><strong>Develop</strong><span>Build the player UI, round engine, and operator tools.</span></li><li><strong>Launch</strong><span>Test the build and hand over deployment notes.</span></li></ol></section>
    @if($serviceFaqs->isNotEmpty())
      <section class="site-width home-section home-faq" aria-labelledby="service-faq-title">
        <div class="feature-intro home-intro">
          <h2 id="service-faq-title">Aviator development <span>FAQs</span></h2>
        </div>
        <div class="faq faq-home">
          @include('frontend.pages.partials.faq-items', ['questions' => $serviceFaqs, 'faqGroup' => 'service-questions'])
        </div>
      </section>
    @endif
@endsection
