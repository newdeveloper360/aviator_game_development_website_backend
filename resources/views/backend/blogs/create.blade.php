@extends('layout.backend')

@section('content')
<h1 class="h3 mb-3">Create Blog</h1>
@include('backend.blogs.partials.form', ['action' => route('backend.blogs.store'), 'method' => 'POST', 'blog' => null])
@endsection
