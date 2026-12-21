<?php echo '<?xml version="1.0" encoding="utf-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@php
    // Only individual posts and CMS pages carry record-based dates.
    $blogRoot = route('frontend.blog.index');
    $entries = collect($items)->push(['loc' => route('frontend.team')])->unique('loc');
    $hasArticles = $entries->contains(fn ($entry) => str_starts_with($entry['loc'], $blogRoot.'/')
        && !str_starts_with($entry['loc'], $blogRoot.'/page/'));
@endphp
@foreach ($entries as $row)
    @continue($row['loc'] === $blogRoot && !$hasArticles)
    @if(str_starts_with($row['loc'], $blogRoot.'/page/'))
        @continue(!preg_match('/^[2-9][0-9]*$/D', basename($row['loc'])))
    @endif
    <url>
        <loc>{{ $row['loc'] === url('/') ? rtrim($row['loc'], '/').'/' : $row['loc'] }}</loc>
        @if(!empty($row['lastmod']) && preg_match('~/(?:blog|page)/[^/]+$~', $row['loc']) && !str_starts_with($row['loc'], $blogRoot.'/page/'))
            <lastmod>{{ $row['lastmod'] }}</lastmod>
        @endif
    </url>
@endforeach
</urlset>
