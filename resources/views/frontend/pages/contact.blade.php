@extends('layout.frontend')

@section('title')
Request an Aviator Game Demo or Development Quote
@endsection
@section('description')
Request an Aviator game demo or a project quote. Tell us about your build type, target devices, wallet integration and operator reporting needs.
@endsection

@section('content')
    <section class="sub-hero page-hero" aria-labelledby="contact-title">
      <div class="site-width">
        <p class="eyebrow">Contact the studio</p>
        <h1 id="contact-title">
          @if($heroHeading)
            {{ $heroHeading[0] }}
            @isset($heroHeading[1])
              <span>{{ $heroHeading[1] }}</span>
            @endisset
          @else
            Let’s talk about <span>your Aviator project</span>
          @endif
        </h1>
        <p>Request a demo or a quote for a custom game, a white label launch or an integration with your existing platform.</p>
      </div>
    </section>
    @if(filled($managedPage?->content))
      <div class="site-width section article-body">{!! $managedPage->content !!}</div>
    @endif
    <section class="site-width section split contact-layout">
      <div><h2>What to include in your inquiry</h2><p>Start with the devices you support and your target launch date. Mention any account or wallet APIs you already use and which reports your operators need. For a demo, tell us which part of the game you’d like to see.</p>
        @if($faqQuickLinks->isNotEmpty())
          <div class="faq">
            @include('frontend.pages.partials.faq-items', ['questions' => $faqQuickLinks, 'faqGroup' => 'studio-faq'])
          </div>
        @endif
      </div>
      <form class="info-card contact-form" id="contact-form" aria-labelledby="inquiry-title" method="post" action="{{ route('frontend.contact.store') }}">
        @csrf
        <input type="hidden" name="form_context" value="contact">
        <h2 id="inquiry-title">Aviator game project inquiry</h2>
        <div class="form-grid">
          <label>Name<input name="name" autocomplete="name" placeholder="Your name" minlength="3" maxlength="255" value="{{ old('name') }}" required></label>
          <label>Phone<input name="phone" type="tel" inputmode="numeric" autocomplete="tel-national" title="Enter a 10-digit mobile number" pattern="[0-9]{10}" maxlength="10" placeholder="10-digit mobile number" value="{{ old('phone') }}" required></label>
          <label class="form-wide">Project details<textarea name="message" rows="5" maxlength="5000" placeholder="Describe your build type, features, and launch requirements" required>{{ old('message') }}</textarea></label>
        </div>
        @if($privacyPolicy)
          <p class="form-notice">See how project information is handled in our <a href="{{ $privacyPolicy->publicUrl() }}">{{ $privacyPolicy->title }}</a>.</p>
        @endif
        <button type="submit" class="btn button button-main">Send Inquiry <span aria-hidden="true">↗</span></button>
        <p class="form-status" data-form-status role="status" @if(!$errors->any() && !session('success')) hidden @endif>{{ $errors->first() ?: session('success') }}</p>
      </form>
    </section>
@endsection
