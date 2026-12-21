@extends('layout.backend')

@section('content')
<h1 class="h3 mb-3">Edit FAQ</h1>
@include('backend.faqs.partials.form', ['action' => route('backend.faqs.update', $faq), 'method' => 'PUT', 'faq' => $faq])
<p class="text-muted small mb-3">Sharable link: <code>{{ route('frontend.faq') }}#{{ $faq->anchorId() }}</code></p>
@endsection
