<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Page;
use Carbon\Carbon;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $now = Carbon::now()->utc()->toAtomString();

        $items = [];

        $static = [
            ['route' => 'frontend.home', 'changefreq' => 'daily', 'priority' => '1.0'],
            ['route' => 'frontend.blog.index', 'changefreq' => 'daily', 'priority' => '0.9'],
            ['route' => 'frontend.about', 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['route' => 'frontend.service', 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['route' => 'frontend.faq', 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['route' => 'frontend.contact', 'changefreq' => 'monthly', 'priority' => '0.8'],
        ];

        foreach ($static as $row) {
            $items[] = [
                'loc' => route($row['route']),
                'lastmod' => now()->format('Y-m-d'),
                'changefreq' => $row['changefreq'],
                'priority' => $row['priority'],
            ];
        }

        $perPage = 6;
        $blogTotal = Blog::query()->count();
        $blogListPages = max(1, (int) ceil($blogTotal / $perPage));
        for ($p = 2; $p <= $blogListPages; $p++) {
            $items[] = [
                'loc' => route('frontend.blog.page', $p),
                'lastmod' => $now,
                'changefreq' => 'weekly',
                'priority' => '0.7',
            ];
        }

        foreach (Blog::query()->select('slug', 'updated_at', 'created_at')->cursor() as $blog) {
            $ts = $blog->updated_at ?? $blog->created_at ?? now();
            $items[] = [
                'loc' => route('frontend.blog.show', $blog->slug),
                'lastmod' => $ts->format('Y-m-d'),
                'changefreq' => 'weekly',
                'priority' => '0.85',
            ];
        }

        $staticRoutes = array_column($static, 'route');
        foreach (Page::query()->where('slug', '!=', 'team')->select('slug', 'updated_at', 'created_at')->cursor() as $page) {
            if (in_array($page->websiteRoute(), $staticRoutes, true)) {
                continue;
            }

            $ts = $page->updated_at ?? $page->created_at ?? now();
            $items[] = [
                'loc' => $page->publicUrl(),
                'lastmod' => $ts->format('Y-m-d'),
                'changefreq' => 'monthly',
                'priority' => '0.65',
            ];
        }

        $xml = view('frontend.seo.sitemap', ['items' => $items])->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function robots(): Response
    {
        $sitemapUrl = route('sitemap');
        $body = implode("\n", [
            'User-agent: *',
            'Allow: /',
            '',
            'Sitemap: '.$sitemapUrl,
        ]);

        return response($body, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
}
