@if(filled($metaKeywords ?? null))
  <meta name="keywords" content="{{ $metaKeywords }}">
@endif
@if(filled($metaCanonical ?? null))
  <link rel="canonical" href="{{ $metaCanonical }}">
  <meta property="og:url" content="{{ $metaCanonical }}">
@endif
@if(filled($metaOgImage ?? null))
  <meta property="og:image" content="{{ asset($metaOgImage) }}">
@endif
