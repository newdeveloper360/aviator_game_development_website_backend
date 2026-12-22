<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Setting;
use App\View\AviatorContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        $company = Setting::query()->first()?->company_name ?? config('app.name');

        return view('frontend.pages.about', [
            'metaDescription' => 'Meet '.$company.' and learn how we design, build, integrate, and test Aviator-style games.',
            'metaKeywords' => 'about '.$company.', Aviator game developers, Aviator development studio',
            'metaCanonical' => route('frontend.about'),
            'metaOgImage' => 'assets/frontend/images/aviator-studio-laptop.png',
        ]);
    }

    public function faq(): View
    {
        $company = Setting::query()->first()?->company_name ?? config('app.name');

        return view('frontend.pages.faq', [
            'metaDescription' => $company.' FAQs cover custom and white label builds, branding, mobile browsers, platform integration, and project scope.',
            'metaKeywords' => 'Aviator development FAQ, Aviator app cost, Aviator software questions',
            'metaCanonical' => route('frontend.faq'),
            'metaOgImage' => 'assets/frontend/images/logo.png',
            'faqs' => Faq::query()->active()->ordered()->get(),
        ]);
    }

    public function service(): View
    {
        $company = Setting::query()->first()?->company_name ?? config('app.name');

        return view('frontend.pages.service', [
            'metaDescription' => $company.' offers custom and white label game builds, player interface design, platform APIs, and operator reporting.',
            'metaKeywords' => 'Aviator development services, Aviator app development company, Aviator admin panel, Aviator API development',
            'metaCanonical' => route('frontend.service'),
            'metaOgImage' => 'assets/frontend/images/aviator-flight.png',
            'serviceFaqs' => Faq::query()->active()->ordered()->get(),
        ]);
    }

    public function dynamic(string $slug): View|RedirectResponse
    {
        $page = Page::where('slug', $slug)->where('slug', '!=', 'team')->firstOrFail();

        if ($route = $page->websiteRoute()) {
            return redirect()->route($route, request()->query(), 301);
        }

        $description = filled($page->meta_description)
            ? (string) $page->meta_description
            : (string) str(strip_tags($page->content))->limit(155);
        [$policyBody, $policyHeadings] = AviatorContent::policyContent((string) $page->content);

        $viewData = [
            'page' => $page,
            'policyBody' => $policyBody,
            'policyHeadings' => $policyHeadings,
            'metaDescription' => $description,
            'metaCanonical' => route('frontend.page.show', $page->slug),
        ];

        if (filled($page->meta_keywords)) {
            $viewData['metaKeywords'] = (string) $page->meta_keywords;
        }

        $viewData['metaOgImage'] = 'assets/frontend/images/logo.png';

        return view('frontend.pages.dynamic', $viewData);
    }
}
