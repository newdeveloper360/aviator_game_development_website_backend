@props([
    'post',
    'variant' => 'grid',
    'lazy' => true,
])

@php
    $isBlog = $post instanceof \App\Models\Blog;
    if ($isBlog) {
        $title = $post->title;
        $url = route('frontend.blog.show', $post->slug);
        $dateFormatted = $post->created_at?->format('M j, Y');
        $datetime = $post->created_at?->toIso8601String();
        $excerpt = filled($post->short_description)
            ? \Illuminate\Support\Str::limit(trim(strip_tags($post->short_description)), 155)
            : \Illuminate\Support\Str::limit(strip_tags($post->content), 155);
        $category = $post->getAttribute('display_category') ?? 'Aviator & platform';
        $picsumRandom = max(1, min(3, ($post->getKey() % 3) + 1));
        $image = $post->featured_image ? asset('storage/'.$post->featured_image) : "https://picsum.photos/600/400?random={$picsumRandom}";
        $isPlaceholder = false;
    } else {
        $title = $post->title;
        $url = '#';
        $dateFormatted = $post->date->format('M j, Y');
        $datetime = $post->date->toIso8601String();
        $excerpt = $post->excerpt;
        $category = $post->category;
        $picsumRandom = max(1, min(3, (hexdec(substr(md5($title), 0, 2)) % 3) + 1));
        $image = $post->image ?? "https://picsum.photos/600/400?random={$picsumRandom}";
        $isPlaceholder = true;
    }
    $headingId = 'insight-' . ($isBlog ? 'db-' . $post->getKey() : 'ph-' . md5($title));
    $isFeatured = $variant === 'featured';
@endphp

<article @class(['insight-card', 'insight-card--featured' => $isFeatured]) aria-labelledby="{{ $headingId }}">
    <div class="insight-card__media">
        @if($isPlaceholder)
            <figure class="insight-card__figure mb-0">
                <img src="{{ $image }}"
                     alt="{{ $title }} — featured image placeholder"
                     class="insight-card__img"
                     @if($lazy && ! $isFeatured) loading="lazy" @else loading="eager" @endif
                     decoding="async"
                     width="640"
                     height="400">
            </figure>
        @else
            <a href="{{ $url }}" class="insight-card__media-link" tabindex="-1" aria-hidden="true">
                <figure class="insight-card__figure mb-0">
                    <img src="{{ $image }}"
                         alt="{{ $title }} — cover image"
                         class="insight-card__img"
                         @if($lazy && ! $isFeatured) loading="lazy" @else loading="eager" @endif
                         decoding="async"
                         width="640"
                         height="400">
                </figure>
            </a>
        @endif
    </div>
    <div class="insight-card__body">
        <div class="insight-card__icon" aria-hidden="true"><i class="bi bi-journal-text"></i></div>
        <span class="insight-card__cat">{{ $category }}</span>
        <time class="insight-card__date" datetime="{{ $datetime }}">{{ $dateFormatted }}</time>
        <h2 id="{{ $headingId }}" @class(['insight-card__title', 'h3' => $isFeatured, 'h5' => ! $isFeatured])>
            @if($isPlaceholder)
                {{ $title }}
            @else
                <a href="{{ $url }}" class="insight-card__title-link stretched-link">{{ $title }}</a>
            @endif
        </h2>
        <p class="insight-card__excerpt">{{ $excerpt }}</p>
        @if($isPlaceholder)
            <span class="insight-card__read insight-card__read--disabled"><span class="badge text-bg-light border">Sample article</span></span>
        @else
            <a href="{{ $url }}" class="insight-card__read">Read more <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        @endif
    </div>
</article>
