@extends('layout.backend')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Blogs</h1>
    <a href="{{ route('backend.blogs.create') }}" class="btn btn-admin-primary btn-sm">Add New Blog</a>
</div>
<x-admin.card>
    <table class="table admin-table align-middle">
        <thead><tr><th>ID</th><th>Title</th><th>Slug</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse($blogs as $blog)
            <tr>
                <td>{{ $blog->id }}</td>
                <td>{{ $blog->title }}</td>
                <td>{{ $blog->slug }}</td>
                <td>
                    <a href="{{ route('backend.blogs.edit',$blog) }}" class="btn btn-edit btn-sm"><i class="bi bi-pencil-square me-1"></i>Edit</a>
                    <form action="{{ route('backend.blogs.destroy',$blog) }}" method="POST" class="d-inline">@csrf @method('DELETE')<button class="btn btn-danger btn-sm"><i class="bi bi-trash me-1"></i>Delete</button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="3">No records found.</td></tr>
        @endforelse
        </tbody>
    </table>
    {{ $blogs->links() }}
</x-admin.card>
@endsection
