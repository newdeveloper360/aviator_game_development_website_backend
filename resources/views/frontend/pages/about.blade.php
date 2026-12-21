@extends('layout.frontend')

@section('title')
About Our Aviator Game Design Studio
@endsection
@section('description')
See how our studio prototypes a flight round, tests player controls and connects a branded Aviator game to your platform.
@endsection

@section('content')
    <section class="sub-hero page-hero" aria-labelledby="about-title">
      <div class="site-width">
        <p class="eyebrow">About our studio</p>
        <h1 id="about-title">
          @if($heroHeading)
            {{ $heroHeading[0] }}
            @isset($heroHeading[1])
              <span>{{ $heroHeading[1] }}</span>
            @endisset
          @else
            Aviator game design <span>and development</span>
          @endif
        </h1>
        <p>Our studio brings flight design, engineering and testing together to build branded games for desktop and mobile browsers.</p>
      </div>
    </section>
    @if(filled($managedPage?->content))
      <div class="site-width section article-body">{!! $managedPage->content !!}</div>
    @endif
    <section class="site-width section split">
      <div><p class="eyebrow">Our approach</p><h2>Start with the player experience</h2><p>In the first prototype, your team can follow the multiplier, try the controls and see exactly when a round opens and closes.</p><p>Once the round feels right, we connect player sessions and wallet events. We also build the admin tools your operators need to check activity against round results.</p><a class="inline-link" href="{{ rtrim(url('/'), '/') }}/service">Explore development services ↗</a></div>
      <figure class="studio-image"><img src="{{ rtrim(asset('frontend'), '/') }}/images/aviator-flight.webp" decoding="async" alt="Red aircraft banking across a purple sky in the game artwork" width="1536" height="1024"><figcaption>Aircraft artwork for the flight sequence</figcaption></figure>
    </section>
    <section class="site-width section section-tight" aria-labelledby="focus-title"><h2 id="focus-title">What we focus on</h2><div class="card-grid"><article class="info-card"><h3>Flight and round design</h3><p>We match the aircraft’s movement to the multiplier and the final result.</p></article><article class="info-card"><h3>Your visual identity</h3><p>Your colors, artwork and type guide the design of each player screen.</p></article><article class="info-card"><h3>Launch readiness</h3><p>We test on target devices and walk operators through the controls.</p></article></div></section>
@endsection
