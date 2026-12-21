@props(['blog', 'lazy' => true])

@php
    $imageAlt = trim(($blog->meta_title ?: $blog->title) . ' — blog cover image');
    $caption = 'Cover: ' . $blog->title;
    $headingId = 'blog-card-heading-' . $blog->getKey();
    $picsumRandom = max(1, min(3, ($blog->getKey() % 3) + 1));
    $thumbnailUrl = $blog->featured_image
        ? asset('storage/'.$blog->featured_image)
        : "https://picsum.photos/600/400?random={$picsumRandom}";
@endphp

<article class="blog-card h-100" aria-labelledby="{{ $headingId }}">
    <figure class="blog-card-image mb-0">
        <img src="{{ $thumbnailUrl }}"
             alt="{{ $imageAlt }}"
             class="blog-card-image__img"
             @if($lazy) loading="lazy" @else loading="eager" @endif
             decoding="async"
             width="600"
             height="400">
        <!-- <figcaption class="small text-muted px-2 pt-1">{{ $caption }}</figcaption> -->
    </figure>
    <section class="blog-card-body">
        <div class="blog-card__icon" aria-hidden="true"><i class="bi bi-journal-richtext"></i></div>
        <time class="blog-card-date d-block" datetime="{{ $blog->created_at?->toIso8601String() }}">{{ $blog->created_at?->format('d M Y') }}</time>
        <h2 id="{{ $headingId }}" class="h5 blog-card-title mt-1">{{ $blog->title }}</h2>
        <p>{{ \Illuminate\Support\Str::limit(filled($blog->short_description) ? trim(strip_tags($blog->short_description)) : strip_tags($blog->content), 120) }}</p>
        <footer class="blog-card-footer">
            <a href="{{ route('frontend.blog.show', $blog->slug) }}" class="blog-read-link">Read Article <i class="bi bi-arrow-right-short" aria-hidden="true"></i><span class="visually-hidden">: {{ $blog->title }}</span></a>
        </footer>
    </section>
</article>
