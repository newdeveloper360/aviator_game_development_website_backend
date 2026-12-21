@extends('layout.backend')

@section('content')
<h1 class="h3 mb-3">Edit Blog</h1>
@include('backend.blogs.partials.form', ['action' => route('backend.blogs.update', $blog), 'method' => 'PUT', 'blog' => $blog])
@endsection
