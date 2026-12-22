<?php

namespace App\View\Composers;

use App\Models\Page;
use App\Models\Setting;
use Illuminate\View\View;

class FrontendLayoutComposer
{
    public function compose(View $view): void
    {
        $data = $view->getData();
        $view->with('legalPages', $data['legalPages'] ?? Page::legalDocuments());

        /** @var Setting|null $global */
        $global = $data['globalSetting'] ?? null;

        $siteName = trim((string) $global?->company_name) ?: 'Aviator Game Development';
        $configuredTitle = trim((string) $global?->site_title);
        $configuredDescription = trim((string) $global?->meta_description);
        $configuredKeywords = trim((string) $global?->meta_keywords);
        $isHome = request()->routeIs('frontend.home');
        $isContentPage = request()->routeIs('frontend.blog.show', 'frontend.page.show');

        $managedPage = $data['managedPage'] ?? null;
        $managedTitle = $managedPage?->meta_title ?: $managedPage?->title;
        $managedDescription = $managedPage?->meta_description;
        $managedKeywords = $managedPage?->meta_keywords;

        $pageDescription = trim((string) ($data['metaDescription'] ?? ''));
        $themeDescription = html_entity_decode(trim($view->getFactory()->yieldContent('description')));
        $metaDescription = $managedDescription ?: (
            ($isHome ? $configuredDescription : '') ?: ($pageDescription ?: ($configuredDescription ?: $themeDescription))
        );

        if ($metaDescription === '') {
            $metaDescription = $siteName.' — custom and white label Aviator games, operator dashboards, and platform integrations.';
        }

        $pageKeywords = trim((string) ($data['metaKeywords'] ?? ''));
        $metaKeywords = $managedKeywords ?: (($isContentPage ? $pageKeywords : '') ?: ($configuredKeywords ?: $pageKeywords));

        $canonical = $data['metaCanonical'] ?? url()->current();

        $image = $this->absoluteUrl($data['metaOgImage'] ?? null);

        if ($image === null || $image === '') {
            $image = $this->absoluteUrl('assets/frontend/images/aviator-flight.png');
        }

        $ogType = $data['ogType'] ?? 'website';
        $twitterCard = 'summary_large_image';

        $view->with('seo', [
            'site_name' => $siteName,
            'site_title' => $configuredTitle ?: $siteName,
            'page_title' => $managedTitle ?: ($isHome ? $configuredTitle : ''),
            'meta_description' => $metaDescription,
            'meta_keywords' => $metaKeywords,
            'robots' => 'index, follow',
            'canonical' => $canonical,
            'image' => $image,
            'og_type' => $ogType,
            'twitter_card' => $twitterCard,
        ]);

        $view->with('studioContact', $this->contactDetails($global));
    }

    public function contactDetails(?Setting $global): array
    {
        $phone = trim((string) $global?->mobile);
        $digits = preg_replace('/\D+/', '', $phone);
        $international = str_starts_with($phone, '+');
        if (! $international && str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
            $international = true;
        }
        if (! $international && strlen($digits) === 10) {
            $digits = '91'.$digits;
        }
        $validPhone = preg_match('/^[1-9][0-9]{9,14}$/D', $digits) === 1;
        $email = trim((string) $global?->email);
        $address = trim((string) $global?->address);

        $socialLinks = [];
        foreach (['facebook' => 'Facebook', 'instagram' => 'Instagram', 'youtube' => 'YouTube'] as $field => $label) {
            if ($url = $this->publicLink($global?->{$field})) {
                $socialLinks[] = ['icon' => $field, 'label' => $label, 'url' => $url];
            }
        }

        return [
            'email' => filter_var($email, FILTER_VALIDATE_EMAIL) ?: null,
            'phone' => $validPhone ? $phone : null,
            'phone_url' => $validPhone ? 'tel:+'.$digits : null,
            'whatsapp_url' => $validPhone ? 'https://wa.me/'.$digits : null,
            'address' => $address,
            'website' => $this->publicLink($global?->website),
            'social_links' => $socialLinks,
        ];
    }

    private function publicLink(?string $value): ?string
    {
        $url = trim((string) $value);

        return filter_var($url, FILTER_VALIDATE_URL) && preg_match('~^https?://~i', $url)
            ? $url
            : null;
    }

    private function absoluteUrl(?string $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            return $value;
        }

        return asset(ltrim($value, '/'));
    }
}
