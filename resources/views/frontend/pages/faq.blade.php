@extends('layout.frontend')

@section('title')
Aviator FAQs | Integration and Game Operations
@endsection
@section('description')
Answers for platform teams about the Aviator Game API, ready-made game, player launch, wallet integration and operator workflows.
@endsection

@section('content')
    <section class="sub-hero page-hero" aria-labelledby="faq-title">
      <div class="site-width">
        <h1 id="faq-title">
          @if($heroHeading)
            {{ $heroHeading[0] }}
            @isset($heroHeading[1])
              <span>{{ $heroHeading[1] }}</span>
            @endisset
          @else
            Aviator <span>FAQs</span>
          @endif
        </h1>
        <p>Find answers about both Aviator options, how players open the game, how wallets connect and what operators can manage.</p>
      </div>
    </section>
    @if(filled($managedPage?->content))
      <div class="site-width section article-body">{!! $managedPage->content !!}</div>
    @endif
    <section class="site-width home-section home-faq" id="faq" aria-label="Frequently asked questions">
      @if($faqs->isEmpty())
        <p>No FAQs have been published yet. You can compare both options below or contact us with a question.</p>
      @else
        <div class="faq faq-home">
          @include('frontend.pages.partials.faq-items', ['questions' => $faqs, 'faqGroup' => 'home-questions'])
        </div>
      @endif
    </section>
    <nav class="site-width detail-related" aria-label="Related pages">
      <a class="btn button button-outline" href="{{ route('frontend.service') }}#build-options">Compare both Aviator options <span class="ui-icon icon-arrow-right" aria-hidden="true"></span></a>
      <a class="btn button button-outline" href="{{ rtrim(url('/'), '/') }}/contact-us">Request a project quote <span class="ui-icon icon-arrow-right" aria-hidden="true"></span></a>
    </nav>
@endsection
