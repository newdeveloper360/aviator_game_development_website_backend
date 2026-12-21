<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    public const PRIVACY_POLICY_SLUG = 'privacy-policy';

    public const LEGAL_PAGE_LABELS = [
        self::PRIVACY_POLICY_SLUG => 'Privacy Policy',
        'terms-and-conditions' => 'Terms and Conditions',
        'refund-policy' => 'Refund Policy',
    ];

    public const WEBSITE_ROUTES = [
        'home' => 'home',
        'about-us' => 'about',
        'service' => 'service',
        'team' => 'team',
        'contact-us' => 'contact',
        'faq' => 'faq',
    ];

    protected $fillable = [
        'title',
        'slug',
        'content',
        'meta_keywords',
        'meta_description',
        'meta_title',
    ];

    /** @return Collection<string, self> */
    public static function legalDocuments(): Collection
    {
        return self::query()->whereIn('slug', array_keys(self::LEGAL_PAGE_LABELS))->get(['slug', 'title'])->keyBy('slug');
    }

    public function websiteRoute(): ?string
    {
        $route = self::WEBSITE_ROUTES[$this->slug] ?? null;

        return $route === null ? null : 'frontend.'.$route;
    }

    public function publicUrl(): string
    {
        return ($route = $this->websiteRoute()) ? route($route) : route('frontend.page.show', $this->slug);
    }
}
