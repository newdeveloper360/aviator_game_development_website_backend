@extends('layout.backend')

@section('content')
<h1 class="h3 mb-3">Edit Page</h1>
@include('backend.pages.partials.form', ['action' => route('backend.pages.update', $page), 'method' => 'PUT', 'page' => $page])
@endsection
