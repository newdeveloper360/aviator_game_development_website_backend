<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    @php($siteLabel = ($globalSetting ?? null)?->company_name ?: config('app.name'))
    <title>@yield('title') — {{ $siteLabel }}</title>
    <link rel="icon" href="{{ asset('assets/frontend/images/favicon-96.png') }}" type="image/png">
    <link href="{{ asset('assets/frontend/css/fonts.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/frontend/css/status.css') }}" rel="stylesheet">
</head>
<body class="status-page">
    <header class="status-header">
        <a class="status-brand" href="{{ url('/') }}">
            <img src="{{ asset('assets/frontend/images/logo-660.png') }}" width="660" height="231" alt="{{ $siteLabel }}">
        </a>
    </header>
    <main class="status-main">
        <article class="status-card" aria-labelledby="status-title">
            <p class="status-label">@yield('status-label', trim($__env->yieldContent('code')))</p>
            <h1 id="status-title" class="status-title">@yield('message')</h1>
            @hasSection('description')
                <p class="status-description">@yield('description')</p>
            @endif
            <div class="status-actions">
                @section('actions')
                    <a class="status-button status-button-primary" href="{{ url('/') }}">{{ __('Back to home') }}</a>
                    <button type="button" class="status-button" onclick="history.back()">{{ __('Go back') }}</button>
                @show
            </div>
        </article>
    </main>
</body>
</html>
