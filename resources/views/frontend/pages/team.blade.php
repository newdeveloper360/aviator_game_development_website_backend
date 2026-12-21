@extends('layout.frontend')

@section('title')
Aviator Game Development Team | Design, Engineering &amp; QA
@endsection
@section('description')
Meet the roles behind an Aviator build. See how designers, platform engineers and QA testers work together from prototype to launch.
@endsection

@section('content')
    <section class="sub-hero page-hero" aria-labelledby="team-title">
      <div class="site-width">
        <p class="eyebrow">Our team</p>
        <h1 id="team-title">
          @if($heroHeading)
            {{ $heroHeading[0] }}
            @isset($heroHeading[1])
              <span>{{ $heroHeading[1] }}</span>
            @endisset
          @else
            Meet the team behind <span>each Aviator build</span>
          @endif
        </h1>
        <p>Flight designers, interface specialists, platform engineers, and testers work together from the first playable round to launch.</p>
      </div>
    </section>
    @if(filled($managedPage?->content))
      <div class="site-width section article-body">{!! $managedPage->content !!}</div>
    @endif
    <section class="home-band" id="team" aria-label="Studio roles">
      <div class="site-width home-section">
        <div class="team-disciplines">
          <article class="info-card discipline-card"><span class="discipline-mark" aria-hidden="true">↗</span><h2 class="detail-card-title">Flight design</h2><p>Designers draw the aircraft and map its movement to the multiplier.</p><a class="inline-link" href="{{ rtrim(url('/'), '/') }}/service#aviator">Explore flight design <span aria-hidden="true">↗</span></a></article>
          <article class="info-card discipline-card"><span class="discipline-mark" aria-hidden="true">◫</span><h2 class="detail-card-title">Player experience</h2><p>Interface designers fit the controls and round history to smaller screens.</p><a class="inline-link" href="{{ rtrim(url('/'), '/') }}/service#design">Explore player experience <span aria-hidden="true">↗</span></a></article>
          <article class="info-card discipline-card"><span class="discipline-mark" aria-hidden="true">⌘</span><h2 class="detail-card-title">Platform engineering</h2><p>Engineers connect sessions and wallets and restore round state after a disconnect.</p><a class="inline-link" href="{{ rtrim(url('/'), '/') }}/service#integrations">Explore platform engineering <span aria-hidden="true">↗</span></a></article>
          <article class="info-card discipline-card"><span class="discipline-mark" aria-hidden="true">✓</span><h2 class="detail-card-title">Launch QA</h2><p>Testers check round changes and reconnections on target devices.</p><a class="inline-link" href="{{ rtrim(url('/'), '/') }}/service#testing">Explore launch QA <span aria-hidden="true">↗</span></a></article>
        </div>
      </div>
    </section>
    <nav class="site-width detail-related" aria-label="Related pages">
      <a class="btn button button-outline" href="{{ rtrim(url('/'), '/') }}/about-us">About the studio <span aria-hidden="true">↗</span></a>
      <a class="btn button button-outline" href="{{ rtrim(url('/'), '/') }}/service#delivery-process">See the launch process <span aria-hidden="true">↗</span></a>
    </nav>
@endsection
