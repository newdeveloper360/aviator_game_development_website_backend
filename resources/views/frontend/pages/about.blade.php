@extends('layout.frontend')

@section('title', 'About Our Aviator Game Development Studio')
@section('description', 'Meet the studio behind the Aviator Game API and ready-made game. Learn how we work with platform teams on integration and launch testing.')

@section('content')
    <section class="sub-hero page-hero" aria-labelledby="about-title">
      <div class="site-width">
        <h1 id="about-title">
          @if($heroHeading)
            {{ $heroHeading[0] }}
            @isset($heroHeading[1])<span>{{ $heroHeading[1] }}</span>@endisset
          @else
            About <span>Aviator Game Development</span>
          @endif
        </h1>
        <p>We build Aviator-style games and the tools gaming platform teams use to integrate and operate them.</p>
      </div>
    </section>
    @if(filled($managedPage?->content))
      <div class="site-width section article-body">{!! $managedPage->content !!}</div>
    @endif
    <section class="site-width section split" aria-labelledby="studio-approach-title">
      <div data-animate="fadeInLeft">
        <h2 id="studio-approach-title">How we work with platform teams</h2>
        <p>We review how your platform signs in players, opens games and handles wallet activity. Together, we agree what your team connects and what we deliver.</p>
        <p>Before launch, we check the player experience on the agreed devices and review whether wallet activity and round records appear as expected for operators.</p>
        <a class="inline-link" href="{{ route('frontend.service') }}#build-options">Compare the API and ready-made game <span class="ui-icon icon-arrow-right" aria-hidden="true"></span></a>
      </div>
      <figure class="studio-image" data-animate="fadeInRight"><img src="{{ asset('assets/frontend/images/about-us.webp') }}" decoding="async" alt="Red aircraft in flight from the Aviator preview" width="1536" height="1024"></figure>
    </section>
@endsection
