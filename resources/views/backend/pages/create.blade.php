@extends('layout.backend')

@section('content')
<h1 class="h3 mb-3">Create Page</h1>
@include('backend.pages.partials.form', ['action' => route('backend.pages.store'), 'method' => 'POST', 'page' => null])
@endsection
