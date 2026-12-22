<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class BlogController extends Controller
{
    private const FALLBACK_OG_IMAGE = 'assets/frontend/images/aviator-flight.png';

    private const PER_PAGE = 6;

    /** @var array<string, list<string>> */
    private const CATEGORY_TERMS = [
        /* Payments checked before platform so “custom payment gateway” is Payments, not Platform (“custom”). */
        'payment' => ['payment', 'gateway', 'upi', 'wallet', 'payout', 'rupee', 'deposit', 'withdraw', 'reconciliation'],
        'security' => ['security', 'auth', 'harden', 'vulnerability', 'secure', 'encryption', 'compliance', 'fraud'],
        'seo' => ['seo', 'search', 'organic', 'ranking', 'content', 'keywords', 'marketing'],
        'business' => ['business', 'growth', 'b2b', 'scale', 'clients', 'revenue', 'operations'],
        'platform' => [
            'aviator', 'flight', 'round', 'multiplier', 'panel', 'results',
            'operator', 'software', 'app', 'website', 'cms', 'admin panel',
            'development', 'architecture', 'api', 'stack', 'laravel', 'frontend', 'backend', 'custom', 'platform',
        ],
    ];

    private const CATEGORY_LABELS = [
        'payment' => 'Wallet integration & payouts',
        'security' => 'Player & platform security',
        'seo' => 'Gaming site SEO & marketing',
        'business' => 'Operator workflows & growth',
        'platform' => 'Aviator game & API integration',
    ];

    public function index(Request $request): View|RedirectResponse
    {
        $page = 1;
        if ($request->routeIs('frontend.blog.page')) {
            $page = (int) $request->route('page');
        }

        if ($page < 1) {
            abort(404);
        }

        if ($request->routeIs('frontend.blog.page') && $page === 1) {
            $target = route('frontend.blog.index');
            if ($qs = $request->getQueryString()) {
                $target .= '?'.$qs;
            }

            return redirect($target, 301);
        }

        $search = trim((string) $request->query('q', ''));
        $catKey = strtolower(trim((string) $request->query('cat', '')));
        if ($catKey === 'development') {
            $catKey = 'platform';
        }

        $filtersActive = $search !== '' || ($catKey !== '' && array_key_exists($catKey, self::CATEGORY_TERMS));

        [$featured, $blogs, $blogLastPage] = $this->resolveBlogListing(
            $page,
            $search,
            $catKey,
            $filtersActive
        );

        $company = Setting::query()->first()?->company_name ?? config('app.name');

        $canonicalUrl = $page === 1 ? route('frontend.blog.index') : route('frontend.blog.page', $page);

        $blogListingSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => $company.' — Aviator & platform insights',
            'url' => $canonicalUrl,
            'description' => $company.' publishes articles on Aviator software, security, payments, SEO, APIs, and platform growth.',
            'isPartOf' => [
                '@type' => 'WebSite',
                'name' => $company,
                'url' => url('/'),
            ],
        ];

        $recentPosts = Blog::query()->latest()->orderByDesc('id')->limit(6)->get(['slug', 'title', 'created_at']);
        $popularTags = Blog::query()->latest()->limit(30)->pluck('meta_keywords')
            ->flatMap(fn ($keywords) => preg_split('/[,;\r\n]+/', (string) $keywords))
            ->map(fn ($tag) => trim($tag))
            ->filter(fn ($tag) => $tag !== '')
            ->groupBy(fn ($tag) => mb_strtolower($tag))
            ->sortByDesc(fn (Collection $matches) => $matches->count())
            ->take(12)
            ->map(fn (Collection $matches) => $matches->first());

        return view('frontend.blog.index', [
            'featuredPost' => $featured,
            'blogs' => $blogs,
            'blogCurrentPage' => $page,
            'blogLastPage' => $blogLastPage,
            'blogQuery' => $search,
            'blogCat' => $catKey,
            'blogCategories' => self::CATEGORY_LABELS,
            'recentPosts' => $recentPosts,
            'popularTags' => $popularTags,
            'metaDescription' => 'Read '.$company.' guides on project planning, player interfaces, round design, and platform integration.',
            'metaKeywords' => 'Aviator software blog, Aviator articles, Aviator app development tips, Aviator platform SEO',
            'metaCanonical' => $canonicalUrl,
            'metaOgImage' => self::FALLBACK_OG_IMAGE,
            'blogListingSchema' => $blogListingSchema,
        ]);
    }

    /**
     * @return array{0: ?Blog, 1: Collection<int, Blog>, 2: int}
     */
    private function resolveBlogListing(int $page, string $search, string $catKey, bool $filtersActive): array
    {
        $listingQuery = Blog::query()->latest();

        if ($search !== '') {
            $term = '%'.$search.'%';
            $listingQuery->where(function ($q) use ($term) {
                $q->where('title', 'like', $term)
                    ->orWhere('short_description', 'like', $term)
                    ->orWhere('content', 'like', $term)
                    ->orWhere('meta_keywords', 'like', $term);
            });
        }

        if ($catKey !== '' && isset(self::CATEGORY_TERMS[$catKey])) {
            $needles = self::CATEGORY_TERMS[$catKey];
            $listingQuery->where(function ($outer) use ($needles) {
                foreach ($needles as $needle) {
                    $t = '%'.$needle.'%';
                    $outer->orWhere(function ($q) use ($t) {
                        $q->where('title', 'like', $t)
                            ->orWhere('short_description', 'like', $t)
                            ->orWhere('content', 'like', $t)
                            ->orWhere('meta_keywords', 'like', $t);
                    });
                }
            });
        }

        $featured = null;
        if (! $filtersActive && $page === 1) {
            $featured = (clone $listingQuery)->first();
        }

        $gridQuery = clone $listingQuery;
        if ($featured instanceof Blog) {
            $gridQuery->where('id', '!=', $featured->id);
        }

        $total = $gridQuery->count();
        $lastPage = max(1, (int) ceil($total / self::PER_PAGE));

        if ($page > $lastPage) {
            abort(404);
        }

        $items = $gridQuery->forPage($page, self::PER_PAGE)->get();
        foreach ($items as $blog) {
            $blog->setAttribute('display_category', $this->inferCategoryLabel($blog));
        }

        if ($featured instanceof Blog) {
            $featured->setAttribute('display_category', $this->inferCategoryLabel($featured));
        }

        return [$featured, $items, $lastPage];
    }

    public function show(string $slug): View
    {
        $blog = Blog::where('slug', $slug)->firstOrFail();
        $relatedPosts = Blog::where('id', '!=', $blog->id)->latest()->take(3)->get();

        $excludeIds = $relatedPosts->pluck('id')->push($blog->id);
        $internalPosts = Blog::query()
            ->whereNotIn('id', $excludeIds)
            ->latest()
            ->take(6)
            ->get();

        $canonical = route('frontend.blog.show', $blog->slug);
        $description = $blog->meta_description
            ?: (filled($blog->short_description) ? $blog->short_description : (string) str($blog->content)->limit(160));
        $ogImageRel = $blog->featured_image ? 'storage/'.$blog->featured_image : self::FALLBACK_OG_IMAGE;
        $ogImage = asset($ogImageRel);

        $publisherName = Setting::query()->value('company_name') ?: config('app.name');
        $articleSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $canonical,
            ],
            'headline' => $blog->title,
            'description' => $description,
            'image' => [$ogImage],
            'datePublished' => $blog->created_at?->toIso8601String(),
            'dateModified' => $blog->updated_at?->toIso8601String(),
            'author' => [
                '@type' => 'Organization',
                'name' => $publisherName,
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => $publisherName,
                'url' => url('/'),
            ],
        ];

        if (filled($blog->meta_keywords)) {
            $articleSchema['keywords'] = $blog->meta_keywords;
        }

        return view('frontend.blog.show', [
            'blog' => $blog,
            'relatedPosts' => $relatedPosts,
            'internalPosts' => $internalPosts,
            'metaDescription' => $description,
            'metaKeywords' => $blog->meta_keywords ?? '',
            'metaCanonical' => $canonical,
            'metaOgImage' => $ogImageRel,
            'ogType' => 'article',
            'articleSchema' => $articleSchema,
        ]);
    }

    private function inferCategoryLabel(Blog $blog): string
    {
        $haystack = strtolower($blog->title.' '.($blog->short_description ?? '').' '.($blog->meta_keywords ?? '').' '.strip_tags($blog->content));

        foreach (self::CATEGORY_TERMS as $key => $terms) {
            foreach ($terms as $term) {
                if (str_contains($haystack, $term)) {
                    return self::CATEGORY_LABELS[$key] ?? ucfirst($key);
                }
            }
        }

        return self::CATEGORY_LABELS['platform'];
    }
}
