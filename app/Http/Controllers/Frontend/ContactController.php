<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\ContactRequest;
use App\Models\Contact;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        $company = Setting::query()->value('company_name') ?: config('app.name');
        $legalPages = Page::legalDocuments();

        return view('frontend.pages.contact', [
            'metaDescription' => 'Contact '.$company.' for an Aviator game development quote, a demo, or help planning an API or operator dashboard.',
            'metaKeywords' => 'contact Aviator game developers, Aviator game development quote, Aviator demo',
            'metaCanonical' => route('frontend.contact'),
            'metaOgImage' => 'assets/frontend/images/aviator-studio-laptop.png',
            'faqQuickLinks' => Faq::query()->active()->ordered()->take(4)->get(),
            'legalPages' => $legalPages,
            'privacyPolicy' => $legalPages->get(Page::PRIVACY_POLICY_SLUG),
        ]);
    }

    public function store(ContactRequest $request): RedirectResponse|JsonResponse
    {
        $data = $request->safe()->except(['form_context']);
        $data['phone'] = filled($data['phone'] ?? null) ? (string) $data['phone'] : '';

        Contact::create($data);

        $message = 'Thank you for your message. Our team will contact you soon.';

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }
}
