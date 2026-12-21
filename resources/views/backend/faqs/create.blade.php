@extends('layout.backend')

@section('content')
<h1 class="h3 mb-3">Create FAQ</h1>
@include('backend.faqs.partials.form', ['action' => route('backend.faqs.store'), 'method' => 'POST', 'faq' => null])
@endsection
