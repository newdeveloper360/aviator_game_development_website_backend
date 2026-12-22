<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Faq;
use App\Models\Setting;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $company = Setting::query()->value('company_name') ?: config('app.name');

        return view('frontend.pages.home', [
            'latestBlogs' => Blog::latest()->take(3)->get(),
            'faqs' => Faq::query()->active()->ordered()->take(8)->get(),
            'metaDescription' => $company.' builds custom and white label Aviator games, operator dashboards, and APIs for account, wallet, and game integration.',
            'metaKeywords' => 'Aviator game development, white label Aviator games, Aviator admin panel, Aviator API integration',
            'metaCanonical' => url('/'),
            'metaOgImage' => 'assets/frontend/images/aviator-devices-hero.png',
        ]);
    }
}
