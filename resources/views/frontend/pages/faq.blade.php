@extends('layout.frontend')

@section('title')
Aviator Game Development FAQs | Planning Your Project
@endsection
@section('description')
Planning an Aviator game? Compare custom and white label builds, review questions from platform teams and prepare a brief for a quote.
@endsection

@section('content')
    <section class="sub-hero page-hero" aria-labelledby="faq-title">
      <div class="site-width">
        <p class="eyebrow">Project planning</p>
        <h1 id="faq-title">
          @if($heroHeading)
            {{ $heroHeading[0] }}
            @isset($heroHeading[1])
              <span>{{ $heroHeading[1] }}</span>
            @endisset
          @else
            Aviator game development <span>questions answered</span>
          @endif
        </h1>
        <p>A custom build lets you define the round rules. A white label build starts with an existing game you can brand and configure.</p>
      </div>
    </section>
    @if(filled($managedPage?->content))
      <div class="site-width section article-body">{!! $managedPage->content !!}</div>
    @endif
    <section class="site-width home-section home-faq" id="faq" aria-label="Frequently asked questions">
      @if($faqs->isEmpty())
        <p>No FAQs available yet.</p>
      @else
        <div class="faq faq-home">
          @include('frontend.pages.partials.faq-items', ['questions' => $faqs, 'faqGroup' => 'home-questions'])
        </div>
      @endif
    </section>
    <nav class="site-width detail-related" aria-label="Related pages">
      <a class="btn button button-outline" href="{{ rtrim(url('/'), '/') }}/service#build-options">Compare custom and white label builds <span aria-hidden="true">↗</span></a>
      <a class="btn button button-outline" href="{{ rtrim(url('/'), '/') }}/contact-us">Request a project quote <span aria-hidden="true">↗</span></a>
    </nav>
@endsection
