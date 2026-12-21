@foreach($questions as $faq)
  <details name="{{ $faqGroup }}" id="{{ $faq->anchorId() }}" @if(request()->query('faq') === (string) $faq->getKey()) open @endif>
    <summary>{{ $faq->question }}</summary>
    <p>{!! nl2br(e($faq->answer)) !!}</p>
  </details>
@endforeach
