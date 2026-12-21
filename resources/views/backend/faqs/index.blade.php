@extends('layout.backend')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">FAQs</h1>
    <a href="{{ route('backend.faqs.create') }}" class="btn btn-admin-primary btn-sm">Add FAQ</a>
</div>
<x-admin.card>
    <table class="table admin-table align-middle">
        <thead>
            <tr>
                <th>Question</th>
                <th>Order</th>
                <th>Visible</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($faqs as $faq)
            <tr>
                <td>{{ Str::limit($faq->question, 80) }}</td>
                <td>{{ $faq->sort_order }}</td>
                <td>{{ $faq->is_active ? 'Yes' : 'No' }}</td>
                <td>
                    <a href="{{ route('frontend.faq') }}#{{ $faq->anchorId() }}" class="btn btn-sm btn-outline-secondary me-1" target="_blank" rel="noopener noreferrer" title="Open on site"><i class="bi bi-box-arrow-up-right"></i></a>
                    <a href="{{ route('backend.faqs.edit', $faq) }}" class="btn btn-edit btn-sm"><i class="bi bi-pencil-square me-1"></i>Edit</a>
                    <form action="{{ route('backend.faqs.destroy', $faq) }}" method="POST" class="d-inline">@csrf @method('DELETE')<button class="btn btn-danger btn-sm" onclick="return confirm('Delete this FAQ?');"><i class="bi bi-trash me-1"></i>Delete</button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4">No FAQs yet. Add your first question and answer.</td></tr>
        @endforelse
        </tbody>
    </table>
    {{ $faqs->links() }}
</x-admin.card>
@endsection
