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
    <article class="blog-article" data-article aria-labelledby="article-title">
      <header class="sub-hero article-header">
        <div class="site-width">
          <nav class="page-breadcrumb" aria-label="Breadcrumb"><a href="{{ rtrim(url('/'), '/') }}/">Home</a><span aria-hidden="true">/</span><a href="{{ rtrim(url('/'), '/') }}/blog">Blog</a><span aria-hidden="true">/</span><span aria-current="page" aria-label="{{ $blog->title }}">Article</span></nav>
          <div class="article-meta">
            <span class="feature-label">Studio notes</span>
            @if($blog->created_at)<time datetime="{{ $blog->created_at->toDateString() }}">{{ $blog->created_at->format('M j, Y') }}</time>@endif
          </div>
          <h1 id="article-title">{{ $blog->title }}</h1>
          @if(filled($blog->short_description))<p class="article-lead">{{ $blog->short_description }}</p>@endif
        </div>
      </header>
      <div class="article-content">
        @if(filled($blog->featured_image))
          @php($coverBase = 'frontend/images/blogs/'.basename($blog->featured_image))
          <img class="article-cover" src="{{ asset('storage/'.$blog->featured_image) }}"
               @if(is_file(public_path($coverBase.'-768.webp')) && is_file(public_path($coverBase.'-1536.webp')))
                 srcset="{{ asset($coverBase.'-768.webp') }} 768w, {{ asset($coverBase.'-1536.webp') }} 1536w"
                 sizes="(max-width: 800px) 95vw, 760px"
               @endif
               alt="{{ $blog->title }}" width="1600" height="900" decoding="async">
        @endif
        <div class="article-body">
          {!! \App\View\AviatorContent::resolveEditorImages((string) $blog->content) !!}
        </div>
        <div class="article-share">
          <button class="btn button button-outline" type="button" data-copy-article hidden>Copy article link</button>
          <p role="status" data-copy-status></p>
          <label class="article-copy-field" hidden>Article link<input type="url" readonly></label>
        </div>
        @if(filled($globalSetting?->company_name))
          <aside class="article-author" aria-label="About the author">
            <img src="{{ asset('frontend/images/favicon-96.png') }}" width="44" height="44" loading="lazy" alt="">
            <strong><a href="{{ route('frontend.about') }}" rel="author">{{ $globalSetting->company_name }}</a></strong>
          </aside>
        @endif
        @if($relatedPosts->isNotEmpty() || $internalPosts->isNotEmpty())
          <section class="article-related" aria-labelledby="related-title">
            <div class="article-related-heading"><h2 id="related-title">Related articles</h2><a class="inline-link" href="{{ route('frontend.blog.index') }}">View all articles <span aria-hidden="true">↗</span></a></div>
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
    </article>
@endsection
