@extends('layout.backend')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Pages</h1>
    <a href="{{ route('backend.pages.create') }}" class="btn btn-admin-primary btn-sm">Add New Page</a>
</div>
<x-admin.card>
    <table class="table admin-table align-middle">
        <thead><tr><th>Title</th><th>Slug</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse($pages as $page)
            <tr>
                <td>{{ $page->title }}</td>
                <td><a href="{{ $page->publicUrl() }}">{{ $page->slug }}</a></td>
                <td>
                    <a href="{{ route('backend.pages.edit',$page) }}" class="btn btn-edit btn-sm"><i class="bi bi-pencil-square me-1"></i>Edit</a>
                    <form action="{{ route('backend.pages.destroy',$page) }}" method="POST" class="d-inline">@csrf @method('DELETE')<button class="btn btn-danger btn-sm"><i class="bi bi-trash me-1"></i>Delete</button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="3">No records found.</td></tr>
        @endforelse
        </tbody>
    </table>
    {{ $pages->links() }}
</x-admin.card>
@endsection
