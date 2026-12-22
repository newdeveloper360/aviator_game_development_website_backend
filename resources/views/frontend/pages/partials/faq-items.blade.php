@foreach($questions as $faq)
  <details name="{{ $faqGroup }}" id="{{ $faq->anchorId() }}" @if(request()->query('faq') === (string) $faq->getKey()) open @endif>
    <summary><span>{{ $faq->question }}</span><span class="ui-icon icon-angle-down" aria-hidden="true"></span></summary>
    <p>{!! nl2br(e($faq->answer)) !!}</p>
  </details>
@endforeach
