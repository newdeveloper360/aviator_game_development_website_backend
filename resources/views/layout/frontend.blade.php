<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  @php
    $homeUrl = rtrim(route('frontend.home'), '/').'/';
    $canonical = request()->routeIs('frontend.home') ? $homeUrl : $seo['canonical'];
    $title = $seo['page_title'] ?: html_entity_decode(trim($__env->yieldContent('title', e($seo['site_title']))));
    $description = trim((string) ($managedPage?->meta_description ?? ''));
    if ($description === '') {
        $description = request()->routeIs('frontend.home')
            ? $seo['meta_description']
            : (html_entity_decode(trim($__env->yieldContent('description'))) ?: $seo['meta_description']);
    }
    $description = str($description)->stripTags()->squish()->toString();
    if (isset($blog) && (blank($blog->meta_description) || $description === $title)) {
        $description = str($blog->short_description ?: $blog->content)->stripTags()->squish()->limit(155, '…', true);
    } elseif (isset($page) && (blank($page->meta_description) || $description === $title)) {
        $description = str(preg_replace('/<\/\w+>/', ' ', $policyBody))->stripTags()->squish()->limit(155, '…', true);
    }
    $description = html_entity_decode((string) $description) ?: $title;
    if (isset($blog) && $title === $blog->meta_description) {
        $title = $blog->title;
    } elseif (isset($page) && $title === $page->meta_description) {
        $title = $page->title.' | '.$seo['site_name'];
    }
    $filtered = isset($blogCurrentPage) && ($blogQuery !== '' || $blogCat !== '');
    $emptyListing = isset($blogCurrentPage) && !$featuredPost && $blogs->isEmpty();
    $emptyFaq = request()->routeIs('frontend.faq') && $faqs->isEmpty() && blank($managedPage?->content);
    $noIndex = $filtered || $emptyListing || $emptyFaq || (isset($page) && blank($policyBody));
    if ($filtered) {
        $title = 'Article search | '.$seo['site_name'];
        $canonical = url()->query($canonical, array_filter(['q' => $blogQuery, 'cat' => $blogCat], fn ($value) => $value !== ''));
    }
    if (($blogCurrentPage ?? 1) > 1) {
        $title .= ' – Page '.$blogCurrentPage;
        $description = 'Page '.$blogCurrentPage.'. '.$description;
    }
    $shareImage = $seo['image'] === asset('frontend/images/logo.png')
        ? asset('frontend/images/logo-660.png') : $seo['image'];
    $shareAlt = match (basename($shareImage)) {
        'aviator-devices-hero.png' => 'Aviator game interface on desktop and mobile',
        'aviator-studio-laptop.png' => 'Aviator round and player controls on a laptop',
        'aviator-flight.png' => 'Red aircraft in flight against a purple sky',
        'logo-660.png' => $seo['site_name'].' logo',
        default => $blog->title ?? $title,
    };
  @endphp
  <title>{{ $title }}</title>
  <meta name="description" content="{{ $description }}">
  <meta name="robots" content="{{ $noIndex ? 'noindex, follow' : $seo['robots'].', max-image-preview:large' }}">
  <link rel="canonical" href="{{ $canonical }}">
  <meta property="og:title" content="{{ $title }}">
  <meta property="og:description" content="{{ $description }}">
  <meta property="og:url" content="{{ $canonical }}">
  <meta property="og:type" content="{{ $seo['og_type'] }}">
  <meta property="og:site_name" content="{{ $seo['site_name'] }}">
  <meta property="og:image" content="{{ $shareImage }}">
  <meta property="og:image:alt" content="{{ $shareAlt }}">
  @if(in_array(basename($shareImage), ['logo-660.png', 'aviator-devices-hero.png', 'aviator-studio-laptop.png', 'aviator-flight.png'], true))
    <meta property="og:image:width" content="{{ basename($shareImage) === 'logo-660.png' ? 660 : 1536 }}">
    <meta property="og:image:height" content="{{ basename($shareImage) === 'logo-660.png' ? 231 : 1024 }}">
    <meta property="og:image:type" content="image/png">
  @endif
  <meta name="twitter:card" content="{{ basename($shareImage) === 'logo-660.png' ? 'summary' : $seo['twitter_card'] }}">
  <meta name="twitter:title" content="{{ $title }}">
  <meta name="twitter:description" content="{{ $description }}">
  <meta name="twitter:image" content="{{ $shareImage }}">
  <meta name="twitter:image:alt" content="{{ $shareAlt }}">
  @yield('meta')
  <link rel="icon" href="{{ asset('frontend/images/favicon-96.png') }}" type="image/png" sizes="96x96">
  <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
  @if(request()->routeIs('frontend.home'))
    <link rel="preload" as="image" href="{{ asset('frontend/images/aviator-flight.webp') }}" type="image/webp" fetchpriority="high">
  @endif
  <link rel="preload" as="font" type="font/woff2" href="{{ asset('frontend/fonts/manrope-latin.woff2') }}" crossorigin>
  <link rel="preload" as="font" type="font/woff2" href="{{ asset('frontend/fonts/dmsans-latin.woff2') }}" crossorigin>
  <link href="{{ asset('frontend/css/fonts.css') }}" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
  @if($studioContact['social_links'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" rel="stylesheet"></noscript>
  @endif
  <link href="{{ asset('frontend/css/style.css') }}" rel="stylesheet">
  <script src="{{ asset('frontend/js/script.js') }}" defer></script>
  @unless($noIndex)
    @php
      $organization = array_filter([
          '@type' => 'Organization', '@id' => $homeUrl.'#organization',
          'name' => $seo['site_name'], 'url' => $homeUrl,
          'logo' => ['@type' => 'ImageObject', 'url' => asset('frontend/images/logo-660.png'), 'width' => 660, 'height' => 231],
          'sameAs' => array_column($studioContact['social_links'], 'url'),
          'email' => $studioContact['email'], 'telephone' => $studioContact['phone'],
      ]);
      $website = [
          '@type' => 'WebSite', '@id' => $homeUrl.'#website',
          'url' => $homeUrl, 'name' => $seo['site_name'], 'publisher' => ['@id' => $organization['@id']],
      ];
      $webPage = [
          '@type' => $blogListingSchema['@type'] ?? match (request()->route()->getName()) {
              'frontend.about' => 'AboutPage',
              'frontend.contact' => 'ContactPage',
              default => 'WebPage',
          },
          '@id' => $canonical.'#webpage', 'url' => $canonical,
          'name' => $title, 'description' => $description,
          'inLanguage' => str_replace('_', '-', app()->getLocale()),
          'isPartOf' => ['@id' => $website['@id']],
      ];
      $graph = [$organization, $website];
      if (!request()->routeIs('frontend.home')) {
          $crumbs = [['Home', $homeUrl]];
          if (isset($blog) || ($blogCurrentPage ?? 1) > 1) {
              $crumbs[] = ['Blog', route('frontend.blog.index')];
          }
          $crumbs[] = [$blog->title ?? $page->title ?? $managedPage->title ?? $title, $canonical];
          $trail = ['@type' => 'BreadcrumbList', '@id' => $canonical.'#breadcrumb'];
          foreach ($crumbs as $index => [$label, $link]) {
              $trail['itemListElement'][] = ['@type' => 'ListItem', 'position' => $index + 1, 'name' => $label, 'item' => $link];
          }
          $webPage['breadcrumb'] = ['@id' => $trail['@id']];
          $graph[] = $trail;
      }
      if (request()->routeIs('frontend.home', 'frontend.about') || !empty($blog->featured_image)) {
          $webPage['primaryImageOfPage'] = [
              '@type' => 'ImageObject', '@id' => $canonical.'#image',
              'url' => request()->routeIs('frontend.about') ? asset('frontend/images/aviator-flight.webp') : $shareImage,
          ];
      }
      if (request()->routeIs('frontend.faq') && $faqs->isNotEmpty()) {
          $webPage['@type'] = 'FAQPage';
          foreach ($faqs as $faq) {
              $webPage['mainEntity'][] = [
                  '@type' => 'Question', '@id' => $canonical.'#'.$faq->anchorId(), 'name' => $faq->question,
                  'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq->answer],
              ];
          }
      }
      foreach ($serviceCards ?? [] as $id => $card) {
          $webPage['mainEntity'][] = [
              '@type' => 'Service', 'url' => $canonical.'#'.$id, 'name' => $card['title'],
              'description' => $card['description'], 'provider' => ['@id' => $organization['@id']],
          ];
      }
      if (isset($articleSchema)) {
          $webPage['mainEntity'] = ['@id' => $canonical.'#article'];
          $graph[] = array_filter([
              '@type' => 'BlogPosting', '@id' => $canonical.'#article',
              'mainEntityOfPage' => ['@id' => $webPage['@id']],
              'headline' => $articleSchema['headline'], 'description' => $description,
              'datePublished' => $articleSchema['datePublished'], 'dateModified' => $articleSchema['dateModified'],
              'author' => filled($globalSetting?->company_name) ? ['@id' => $organization['@id']] : null,
              'publisher' => ['@id' => $organization['@id']],
              'image' => isset($webPage['primaryImageOfPage']) ? ['@id' => $webPage['primaryImageOfPage']['@id']] : null,
          ]);
      }
      $graph[] = $webPage;
      $structuredData = ['@context' => 'https://schema.org', '@graph' => $graph];
    @endphp
    <script type="application/ld+json">@json($structuredData)</script>
  @endunless
</head>
<body>
  <a class="skip" href="#main">Skip to content</a>
  @include('frontend.pages.partials.header')
  <main id="main" tabindex="-1">
    @yield('content')
  </main>
  @include('frontend.pages.partials.footer')
  @yield('overlays')
  @stack('scripts')
</body>
</html>
