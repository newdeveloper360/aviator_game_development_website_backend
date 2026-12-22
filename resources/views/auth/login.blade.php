@extends('layout.auth')

@section('title', 'Admin Login')

@section('content')
    <main class="login-page" aria-labelledby="login-heading">
        <div class="login-panel">
            <div class="login-content">
                <img class="login-logo" src="{{ asset('assets/frontend/images/logo.png') }}" width="2121" height="741" alt="{{ config('app.name') }}">

                <div class="login-intro">
                    <h1 id="login-heading">{{ __('Admin sign in') }}</h1>
                    <p>{{ __('Enter your email and password to access the dashboard.') }}</p>
                </div>

                <x-alerts />

                <form method="POST" action="{{ route('login.attempt') }}" class="login-form" novalidate>
                    @csrf
                    <div class="login-field">
                        <label for="login-email">{{ __('Email address') }}</label>
                        <div class="login-input">
                            <i class="bi bi-envelope" aria-hidden="true"></i>
                            <input id="login-email" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required autocomplete="username" @error('email') aria-invalid="true" @enderror>
                        </div>
                    </div>
                    <div class="login-field">
                        <label for="login-password">{{ __('Password') }}</label>
                        <div class="login-input">
                            <i class="bi bi-lock" aria-hidden="true"></i>
                            <input id="login-password" type="password" name="password" placeholder="••••••••" required autocomplete="current-password" @error('password') aria-invalid="true" @enderror>
                        </div>
                    </div>
                    <label class="login-remember" for="remember">
                        <input type="checkbox" name="remember" value="1" id="remember">
                        <span>{{ __('Remember me') }}</span>
                    </label>
                    <button type="submit" class="login-submit">
                        {{ __('Sign in') }}
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </button>
                </form>

                <a class="login-home" href="{{ route('frontend.home') }}">
                    <i class="bi bi-arrow-left" aria-hidden="true"></i>
                    {{ __('Back to website') }}
                </a>
            </div>
        </div>
        <div class="login-art" aria-hidden="true">
            <img src="{{ asset('assets/frontend/images/aviator-flight.png') }}" width="1536" height="1024" alt="">
        </div>
    </main>
@endsection
