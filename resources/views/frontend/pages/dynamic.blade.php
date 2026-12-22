@extends('layout.frontend')

@section('title', $page->meta_title ?: $page->title)

@section('content')
    <section class="sub-hero policy-hero" aria-labelledby="policy-title">
      <div class="site-width">
        <nav class="page-breadcrumb" aria-label="Breadcrumb">
          <a href="{{ route('frontend.home') }}">Home</a><span class="ui-icon icon-angle-right" aria-hidden="true"></span><span aria-current="page">{{ $page->title }}</span>
        </nav>
        <h1 id="policy-title">{{ $page->title }}</h1>
      </div>
    </section>
    @if(filled($policyBody))
      <div @class(['site-width', 'policy-layout' => $policyHeadings !== [], 'section' => $policyHeadings === []])>
        @if($policyHeadings !== [])
          <nav class="policy-contents info-card" aria-labelledby="policy-contents-title">
            <h2 id="policy-contents-title">On this page</h2>
            <ul>
              @foreach($policyHeadings as $heading)
                <li><a href="#{{ $heading['id'] }}">{{ $heading['title'] }}</a></li>
              @endforeach
            </ul>
          </nav>
        @endif
        <article class="policy-copy" id="policy-text" aria-labelledby="policy-title">
          <div class="article-body">{!! $policyBody !!}</div>
        </article>
      </div>
    @endif
@endsection
