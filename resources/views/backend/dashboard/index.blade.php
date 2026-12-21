@extends('layout.backend')

@section('content')
<div class="dash-hero mb-4">
    <div class="dash-hero-inner">
        <div class="dash-hero-text">
            <p class="dash-hero-kicker mb-1">{{ __('Admin overview') }}</p>
            <h1 class="dash-hero-title mb-2">{{ __('Welcome back') }}</h1>
            <p class="dash-hero-sub mb-0">{{ __('Manage content, settings, and inquiries from one place.') }}</p>
        </div>
        <div class="dash-hero-meta">
            <span class="dash-hero-date"><i class="bi bi-calendar3 me-2" aria-hidden="true"></i>{{ now()->translatedFormat('l, j F Y') }}</span>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <a href="{{ route('backend.blogs.index') }}" class="dash-quick-card dash-quick-blog">
            <span class="dash-quick-icon"><i class="bi bi-journal-text" aria-hidden="true"></i></span>
            <span class="dash-quick-label">{{ __('Manage blog') }}</span>
            <span class="dash-quick-hint">{{ __('Published articles') }}</span>
            <span class="dash-quick-arrow"><i class="bi bi-arrow-right" aria-hidden="true"></i></span>
        </a>
    </div>
    <div class="col-sm-6 col-xl-3">
        <a href="{{ route('backend.settings.edit') }}" class="dash-quick-card dash-quick-settings">
            <span class="dash-quick-icon"><i class="bi bi-sliders2" aria-hidden="true"></i></span>
            <span class="dash-quick-label">{{ __('Manage settings') }}</span>
            <span class="dash-quick-hint">{{ __('Site & SEO') }}</span>
            <span class="dash-quick-arrow"><i class="bi bi-arrow-right" aria-hidden="true"></i></span>
        </a>
    </div>
    <div class="col-sm-6 col-xl-3">
        <a href="{{ route('sitemap') }}" class="dash-quick-card dash-quick-sitemap" target="_blank" rel="noopener noreferrer">
            <span class="dash-quick-icon"><i class="bi bi-diagram-3" aria-hidden="true"></i></span>
            <span class="dash-quick-label">{{ __('View sitemap') }}</span>
            <span class="dash-quick-hint">{{ __('Opens XML') }}</span>
            <span class="dash-quick-arrow"><i class="bi bi-box-arrow-up-right" aria-hidden="true"></i></span>
        </a>
    </div>
    <div class="col-sm-6 col-xl-3">
        <a href="{{ route('backend.user.password.edit') }}" class="dash-quick-card dash-quick-password">
            <span class="dash-quick-icon"><i class="bi bi-key" aria-hidden="true"></i></span>
            <span class="dash-quick-label">{{ __('Change password') }}</span>
            <span class="dash-quick-hint">{{ __('Account security') }}</span>
            <span class="dash-quick-arrow"><i class="bi bi-arrow-right" aria-hidden="true"></i></span>
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="dash-stat-tile dash-stat-tile-blogs">
            <div class="dash-stat-tile-icon"><i class="bi bi-journal-richtext" aria-hidden="true"></i></div>
            <div class="dash-stat-tile-body">
                <span class="dash-stat-tile-value">{{ $blogCount }}</span>
                <span class="dash-stat-tile-label">{{ __('Blogs') }}</span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="dash-stat-tile dash-stat-tile-pages">
            <div class="dash-stat-tile-icon"><i class="bi bi-file-earmark-text" aria-hidden="true"></i></div>
            <div class="dash-stat-tile-body">
                <span class="dash-stat-tile-value">{{ $pageCount }}</span>
                <span class="dash-stat-tile-label">{{ __('Pages') }}</span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="dash-stat-tile dash-stat-tile-contacts">
            <div class="dash-stat-tile-icon"><i class="bi bi-envelope-paper" aria-hidden="true"></i></div>
            <div class="dash-stat-tile-body">
                <span class="dash-stat-tile-value">{{ $contactCount }}</span>
                <span class="dash-stat-tile-label">{{ __('All contacts') }}</span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="dash-stat-tile dash-stat-tile-pending @if($pendingContactCount > 0) is-alert @endif">
            <div class="dash-stat-tile-icon"><i class="bi bi-hourglass-split" aria-hidden="true"></i></div>
            <div class="dash-stat-tile-body">
                <span class="dash-stat-tile-value">{{ $pendingContactCount }}</span>
                <span class="dash-stat-tile-label">{{ __('Pending') }}</span>
            </div>
        </div>
    </div>
</div>

<x-admin.card title="{{ __('Pending contact messages') }}">
    @if($pendingContacts->isEmpty())
        <div class="dash-empty-pending text-center py-4 px-3">
            <div class="dash-empty-icon mb-3"><i class="bi bi-check2-circle" aria-hidden="true"></i></div>
            <p class="mb-2 fw-semibold text-secondary">{{ __('No pending inquiries') }}</p>
            <p class="small text-muted mb-3">{{ __('New contact form submissions will appear here.') }}</p>
            <a href="{{ route('backend.contacts.index') }}" class="btn btn-admin-outline btn-sm">{{ __('View all contacts') }}</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table admin-table align-middle mb-0 dash-pending-table">
                <thead>
                    <tr>
                        <th>{{ __('Name') }}</th>
                        <th>{{ __('Phone') }}</th>
                        <th>{{ __('Message') }}</th>
                        <th>{{ __('Received') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendingContacts as $contact)
                        <tr>
                            <td class="fw-semibold">{{ $contact->name }}</td>
                            <td>{{ $contact->phone !== '' ? $contact->phone : '—' }}</td>
                            <td><span class="dash-msg-preview">{{ Str::limit($contact->message, 72) }}</span></td>
                            <td class="text-muted small text-nowrap">{{ $contact->created_at?->diffForHumans() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="border-top pt-3 mt-2 d-flex flex-wrap gap-2 justify-content-between align-items-center">
            <span class="small text-muted">{{ __('Showing :count pending.', ['count' => $pendingContactCount]) }}</span>
            <a href="{{ route('backend.contacts.index') }}" class="btn btn-admin-primary btn-sm">{{ __('Open contacts') }} <i class="bi bi-arrow-right-short ms-1" aria-hidden="true"></i></a>
        </div>
    @endif
</x-admin.card>
@endsection
