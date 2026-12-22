@extends('layout.frontend')

@section('title')
Aviator Blog | API Integration and Game Operations
@endsection
@section('description')
Read about Aviator API integration, player launch, wallet handoff and operator workflows for gaming platforms.
@endsection

@section('content')
    @php($posts = collect([$featuredPost])->filter()->concat($blogs))
    <section class="sub-hero page-hero" aria-labelledby="blog-title">
      <div class="site-width">
        <h1 id="blog-title">Aviator <span>development blog</span></h1>
        <p>Guides for platform teams on API integration, player launch, wallet handoff and day-to-day game operations.</p>
      </div>
    </section>
    <div class="site-width section blog-with-sidebar blog-listing">
    <section class="blog-main" aria-labelledby="articles-title">
      <div class="section-heading">
        <h2 id="articles-title">{{ $blogQuery !== '' || $blogCat !== '' ? 'Article results' : 'Latest articles' }}@if($blogCurrentPage > 1) – Page {{ $blogCurrentPage }}@endif</h2>
      </div>
      @if($posts->isEmpty())
        @if($blogQuery !== '' || $blogCat !== '')
          <p role="status">No articles match your search. <a class="inline-link" href="{{ route('frontend.blog.index') }}">Clear search</a></p>
        @else
          <p role="status">No articles have been published yet.</p>
        @endif
      @else
        <div class="card-grid">
          @foreach($posts as $post)
            @include('frontend.pages.partials.blog-card', ['post' => $post, 'firstCover' => $loop->first])
          @endforeach
        </div>
      @endif
      @if($blogLastPage > 1)
        @php($filters = array_filter(['q' => $blogQuery, 'cat' => $blogCat], fn ($value) => $value !== ''))
        <nav class="detail-related" aria-label="Article pages">
          @if($blogCurrentPage > 1)
            <a class="btn button button-outline" rel="prev" aria-label="Previous article page" href="{{ $blogCurrentPage === 2 ? route('frontend.blog.index', $filters) : route('frontend.blog.page', ['page' => $blogCurrentPage - 1] + $filters) }}"><span class="ui-icon icon-arrow-left" aria-hidden="true"></span> Previous</a>
          @endif
          @if($blogCurrentPage < $blogLastPage)
            <a class="btn button button-outline" rel="next" aria-label="Next article page" href="{{ route('frontend.blog.page', ['page' => $blogCurrentPage + 1] + $filters) }}">Next <span class="ui-icon icon-arrow-right" aria-hidden="true"></span></a>
          @endif
        </nav>
      @endif
    </section>
    <aside class="blog-sidebar" aria-label="Browse blog articles">
      <section class="info-card blog-sidebar-card" aria-labelledby="blog-search-title">
        <h2 id="blog-search-title">Search</h2>
        <form class="blog-search" role="search" aria-labelledby="blog-search-title" method="get" action="{{ route('frontend.blog.index') }}">
          @if($blogCat !== '')<input type="hidden" name="cat" value="{{ $blogCat }}">@endif
          <input type="search" name="q" aria-label="Search Aviator articles" value="{{ $blogQuery }}" placeholder="e.g. player launch">
          <button class="btn button button-main" type="submit">Search</button>
        </form>
      </section>
      <nav class="info-card blog-sidebar-card" aria-labelledby="blog-categories-title">
        <h2 id="blog-categories-title">Categories</h2>
        @php($categoryQuery = $blogQuery === '' ? [] : ['q' => $blogQuery])
        <ul class="blog-sidebar-links">
          <li><a href="{{ route('frontend.blog.index', $categoryQuery) }}" @if($blogCat === '') aria-current="true" @endif>All Aviator articles</a></li>
          @foreach($blogCategories as $key => $label)
            <li><a href="{{ route('frontend.blog.index', ['cat' => $key] + $categoryQuery) }}" @if($blogCat === $key) aria-current="true" @endif>{{ $label }}</a></li>
          @endforeach
        </ul>
      </nav>
      @if($recentPosts->isNotEmpty())
        <nav class="info-card blog-sidebar-card" aria-labelledby="blog-recent-title">
          <h2 id="blog-recent-title">Recent posts</h2>
          <ul class="blog-sidebar-links">
            @foreach($recentPosts as $post)
              <li><a href="{{ route('frontend.blog.show', $post->slug) }}">{{ $post->title }}</a></li>
            @endforeach
          </ul>
        </nav>
      @endif
      @if($popularTags->isNotEmpty())
        <nav class="info-card blog-sidebar-card" aria-labelledby="blog-tags-title">
          <h2 id="blog-tags-title">Popular tags</h2>
          <ul class="blog-tags">
            @foreach($popularTags as $tag)
              <li><a href="{{ route('frontend.blog.index', ['q' => $tag]) }}">{{ $tag }}</a></li>
            @endforeach
          </ul>
        </nav>
      @endif
    </aside>
    </div>
@endsection
