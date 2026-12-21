@extends('layout.frontend')

@section('title')
Aviator Game Development Blog | Real-Time Game Systems
@endsection
@section('description')
Read our development journal for practical guidance on real-time game systems, player interfaces and integration with existing platforms.
@endsection

@section('content')
    @php($posts = collect([$featuredPost])->filter()->concat($blogs))
    <section class="sub-hero page-hero" aria-labelledby="blog-title">
      <div class="site-width">
        <p class="eyebrow">Studio notes</p>
        <h1 id="blog-title">Aviator game <span>development journal.</span></h1>
        <p>Explore how real-time game systems work, from sending round updates to displaying the latest result on a player’s screen.</p>
      </div>
    </section>
    <section class="site-width section" aria-labelledby="articles-title">
      <div class="section-heading">
        <h2 id="articles-title">{{ $blogQuery !== '' || $blogCat !== '' ? 'Article results' : 'Latest articles' }}@if($blogCurrentPage > 1) – Page {{ $blogCurrentPage }}@endif</h2>
        <form role="search" aria-label="Blog" method="get" action="{{ route('frontend.blog.index') }}">
          @if($blogCat !== '')<input type="hidden" name="cat" value="{{ $blogCat }}">@endif
          <label class="search-box">Search articles<input type="search" name="q" value="{{ $blogQuery }}" placeholder="Search by topic"></label>
        </form>
      </div>
      @if($posts->isEmpty())
        <p role="status">No articles found.</p>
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
            <a class="btn button button-outline" rel="prev" aria-label="Previous article page" href="{{ $blogCurrentPage === 2 ? route('frontend.blog.index', $filters) : route('frontend.blog.page', ['page' => $blogCurrentPage - 1] + $filters) }}">Previous</a>
          @endif
          @if($blogCurrentPage < $blogLastPage)
            <a class="btn button button-outline" rel="next" aria-label="Next article page" href="{{ route('frontend.blog.page', ['page' => $blogCurrentPage + 1] + $filters) }}">Next</a>
          @endif
        </nav>
      @endif
    </section>
@endsection
