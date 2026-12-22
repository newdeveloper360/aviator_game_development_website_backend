@extends('layout.frontend')

@section('title', $blog->meta_title ?: $blog->title)

@section('meta')
  @if($blog->created_at)
    <meta property="article:published_time" content="{{ $blog->created_at->toIso8601String() }}">
  @endif
  @if($blog->updated_at)
    <meta property="article:modified_time" content="{{ $blog->updated_at->toIso8601String() }}">
  @endif
@endsection

@section('content')
    @php
      [$articleHtml, $headings] = \App\View\AviatorContent::policyContent(
          \App\View\AviatorContent::resolveEditorImages((string) $blog->content),
          'article-section-'
      );
      $articleUrl = route('frontend.blog.show', $blog->slug);
      $shareUrl = rawurlencode($articleUrl);
    @endphp
    <article class="blog-article" data-article aria-labelledby="article-title">
      <header class="sub-hero article-header">
        <div class="site-width">
          <nav class="page-breadcrumb" aria-label="Breadcrumb"><a href="{{ rtrim(url('/'), '/') }}/">Home</a><span class="ui-icon icon-angle-right" aria-hidden="true"></span><a href="{{ rtrim(url('/'), '/') }}/blog">Blog</a><span class="ui-icon icon-angle-right" aria-hidden="true"></span><span aria-current="page" aria-label="{{ $blog->title }}">Article</span></nav>
          <h1 id="article-title">{{ $blog->title }}</h1>
          @if(filled($blog->short_description))<p class="article-lead">{{ $blog->short_description }}</p>@endif
        </div>
      </header>
      <div class="site-width article-content blog-with-sidebar article-layout">
        <div class="blog-main">
        @if(filled($blog->featured_image))
          @php($coverBase = 'assets/frontend/images/blogs/'.basename($blog->featured_image))
          <img class="article-cover" src="{{ asset('storage/'.$blog->featured_image) }}"
               @if(is_file(public_path($coverBase.'-768.webp')) && is_file(public_path($coverBase.'-1536.webp')))
                 srcset="{{ asset($coverBase.'-768.webp') }} 768w, {{ asset($coverBase.'-1536.webp') }} 1536w"
                 sizes="(max-width: 850px) 94vw, 760px"
               @endif
               alt="{{ $blog->title }}" width="1600" height="900" decoding="async">
        @endif
        <div class="article-body">
          {!! $articleHtml !!}
        </div>
        @if($relatedPosts->isNotEmpty() || $internalPosts->isNotEmpty())
          <section class="article-related" aria-labelledby="related-title">
            <div class="article-related-heading"><h2 id="related-title">Related articles</h2><a class="inline-link" href="{{ route('frontend.blog.index') }}">View all articles <span class="ui-icon icon-arrow-right" aria-hidden="true"></span></a></div>
            <div class="article-related-grid">
              @foreach($relatedPosts as $post)
                @include('frontend.pages.partials.blog-card', ['post' => $post, 'articleLink' => false])
              @endforeach
            </div>
            @if($internalPosts->isNotEmpty())
              <ul>
                @foreach($internalPosts as $post)
                  <li><a class="inline-link" href="{{ route('frontend.blog.show', $post->slug) }}">{{ $post->title }}</a></li>
                @endforeach
              </ul>
            @endif
          </section>
        @endif
        </div>
        <aside class="blog-sidebar" aria-label="Article navigation and sharing">
          <nav class="info-card blog-sidebar-card" aria-labelledby="article-contents">
            <h2 id="article-contents">On this page</h2>
            <ul class="blog-sidebar-links">
              <li><a href="#article-title">Article overview</a></li>
              @foreach($headings as $heading)
                <li><a href="#{{ rawurlencode($heading['id']) }}">{{ $heading['title'] }}</a></li>
              @endforeach
            </ul>
          </nav>
          <section class="info-card blog-sidebar-card" aria-labelledby="share-title">
            <h2 id="share-title">Share</h2>
            <div class="article-share">
              <a class="button button-outline" href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Share on Facebook"><span class="ui-icon icon-facebook" aria-hidden="true"></span></a>
              <a class="button button-outline" href="https://x.com/intent/tweet?url={{ $shareUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Share on X"><span aria-hidden="true">𝕏</span></a>
              <a class="button button-outline" href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Share on LinkedIn"><span aria-hidden="true">in</span></a>
              <button class="button button-outline" type="button" data-copy-article="{{ $articleUrl }}" aria-label="Copy article link" hidden><span class="ui-icon icon-copy" aria-hidden="true"></span></button>
            </div>
            <p role="status" data-copy-status></p>
            <label class="article-copy-field" hidden>Article link<input type="url" readonly></label>
          </section>
          <section class="info-card blog-sidebar-card" aria-labelledby="article-blog-title">
            <h2 id="article-blog-title">Blog</h2>
            <div class="blog-sidebar-actions">
              <a class="btn button button-outline" href="{{ route('frontend.blog.index') }}">Browse Aviator guides</a>
              <a class="btn button button-main" href="{{ route('frontend.contact') }}#contact-form">Discuss your Aviator project</a>
            </div>
          </section>
        </aside>
      </div>
    </article>
@endsection
