@extends('layout.frontend')

@section('title')
Request an Aviator Demo or Quote
@endsection
@section('description')
Request a demo or quote for the Aviator Game API or ready-made game. Share your platform, account and wallet setup, and target launch date.
@endsection

@section('content')
    <section class="sub-hero page-hero" aria-labelledby="contact-title">
      <div class="site-width">
        <h1 id="contact-title">
          @if($heroHeading)
            {{ $heroHeading[0] }}
            @isset($heroHeading[1])
              <span>{{ $heroHeading[1] }}</span>
            @endisset
          @else
            Request an Aviator <span>demo or quote</span>
          @endif
        </h1>
        <p>Tell us what you want to add to your platform and what you’d like to see in a demo.</p>
      </div>
    </section>
    @if(filled($managedPage?->content))
      <div class="site-width section article-body">{!! $managedPage->content !!}</div>
    @endif
    <section class="site-width section split contact-layout">
      <div>
        <h2>What to include</h2>
        <ul class="contact-brief">
          <li>Your preferred option: Aviator Game API or ready-made game.</li>
          <li>Your current gaming platform or project.</li>
          <li>How player accounts and wallets work today.</li>
          <li>Your target launch date, if known.</li>
        </ul>
        @if($faqQuickLinks->isNotEmpty())
          <div class="faq">
            @include('frontend.pages.partials.faq-items', ['questions' => $faqQuickLinks, 'faqGroup' => 'studio-faq'])
          </div>
        @endif
      </div>
      <form class="info-card contact-form" id="contact-form" aria-labelledby="inquiry-title" method="post" action="{{ route('frontend.contact.store') }}">
        @csrf
        <input type="hidden" name="form_context" value="contact">
        <h2 id="inquiry-title">Tell us about your project</h2>
        <div class="form-grid">
          <label>Name<input name="name" autocomplete="name" placeholder="Your name" minlength="3" maxlength="255" value="{{ old('name') }}" required></label>
          <label>Phone<input name="phone" type="tel" inputmode="numeric" autocomplete="tel-national" title="Enter a 10-digit mobile number" pattern="[0-9]{10}" maxlength="10" placeholder="10-digit mobile number" value="{{ old('phone') }}" required></label>
          <label class="form-wide">Project details<textarea name="message" rows="5" maxlength="5000" placeholder="Preferred option, current platform, account and wallet setup, target launch date" required>{{ old('message') }}</textarea></label>
        </div>
        @if($privacyPolicy)
          <p class="form-notice">See how project information is handled in our <a href="{{ $privacyPolicy->publicUrl() }}">{{ $privacyPolicy->title }}</a>.</p>
        @endif
        <button type="submit" class="btn button button-main">Send Inquiry <span class="ui-icon icon-paper-plane" aria-hidden="true"></span></button>
        <p class="form-status" data-form-status role="status" @if(!$errors->any() && !session('success')) hidden @endif>{{ $errors->first() ?: session('success') }}</p>
        @php($contactLinks = app(\App\View\Composers\FrontendLayoutComposer::class)->contactDetails($globalSetting))
        @if($contactLinks['email'] || $contactLinks['social_links'])
          <div class="contact-icons" role="group" aria-label="Studio contact links">
            @if($contactLinks['email'])
              <a href="mailto:{{ $contactLinks['email'] }}" aria-label="Email the studio"><span class="ui-icon icon-envelope" aria-hidden="true"></span></a>
            @endif
            @foreach($contactLinks['social_links'] as $profile)
              <a href="{{ $profile['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $profile['label'] }}"><span class="ui-icon icon-{{ $profile['icon'] }}" aria-hidden="true"></span></a>
            @endforeach
          </div>
        @endif
      </form>
    </section>
@endsection
