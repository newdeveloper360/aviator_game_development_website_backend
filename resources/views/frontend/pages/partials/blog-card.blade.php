<article class="info-card note-card" data-animate="fadeIn">
  @if(filled($post->featured_image))
    <div class="note-cover">
      @php($cardCover = 'assets/frontend/images/blogs/'.basename($post->featured_image).'-768.webp')
      <img src="{{ asset('storage/'.$post->featured_image) }}"
           @if(is_file(public_path($cardCover)))
             srcset="{{ asset($cardCover) }} 768w" sizes="(max-width: 490px) 94vw, (max-width: 740px) 45vw, 390px"
           @endif
           alt="" width="860" height="500" decoding="async"
           @if($firstCover ?? false) fetchpriority="high" @else loading="lazy" @endif>
      <span>{{ $post->display_category ?? 'Studio notes' }}</span>
    </div>
  @endif
  <div class="note-copy">
    <h3><a href="{{ route('frontend.blog.show', $post->slug) }}">{{ $post->title }}</a></h3>
    <p>{{ html_entity_decode(str($post->short_description ?: $post->content)->stripTags()->squish()->limit(160, '…', true)) }}</p>
    @if($articleLink ?? true)
      <a class="inline-link" href="{{ route('frontend.blog.show', $post->slug) }}" aria-label="Read article: {{ $post->title }}">Read article <span class="ui-icon icon-arrow-right" aria-hidden="true"></span></a>
    @endif
  </div>
</article>
