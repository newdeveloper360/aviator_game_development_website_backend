@extends('layout.backend')

@section('content')
<h1 class="h3 mb-3">Contacts</h1>
<x-admin.card>
    <table class="table admin-table align-middle mb-2">
        <thead>
            <tr><th>ID</th><th>Name</th><th>Phone</th><th>Message</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
        @forelse($contacts as $contact)
            <tr>
                <td>{{ $contact->id }}</td>
                <td>{{ $contact->name }}</td>
                <td>{{ $contact->phone !== '' ? $contact->phone : '—' }}</td>
                <td class="text-truncate" style="max-width: 250px;">{{ $contact->message }}</td>
                <td>
                    <small class="text-success fw-semibold d-block">{{ $contact->created_at?->translatedFormat('d F Y') }}</small>
                    <small class="text-muted small d-block" style="font-size: 0.8rem;">{{ $contact->created_at?->diffForHumans() }}</small>
                </td>
                <td><span class="badge status-{{ $contact->status }}">{{ ucfirst($contact->status) }}</span></td>
                <td width="150">
                    <select name="status" class="form-select form-select-sm" onchange="updateStatus(this, '{{ route('backend.contacts.status', $contact) }}')">
                        <option value="pending" @selected($contact->status === 'pending')>Pending</option>
                        <option value="approved" @selected($contact->status === 'approved')>Approved</option>
                        <option value="rejected" @selected($contact->status === 'rejected')>Rejected</option>
                    </select>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">No contacts found.</td></tr>
        @endforelse
        </tbody>
    </table>
    {{ $contacts->links() }}
</x-admin.card>

@push('scripts')
    <script>
        function updateStatus(select, url) {
            fetch(url, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                credentials: 'same-origin',
                body: JSON.stringify({ status: select.value }),
            })
                .then(async (res) => {
                    const data = await res.json().catch(() => ({}));

                    if (!res.ok) {
                        const msg = data.message || (data.errors && Object.values(data.errors).flat().join(' ')) || ('Request failed (' + res.status + ')');
                        toastError(msg);
                        return;
                    }

                    if (data.success) {
                        toastSuccess(data.message || 'Saved.');
                        const row = select.closest('tr');
                        const badge = row && row.querySelector('.badge');
                        if (badge) {
                            badge.textContent = select.options[select.selectedIndex].text;
                            badge.className = 'badge status-' + select.value;
                        }
                    } else {
                        toastError(data.message || 'Update failed.');
                    }
                })
                .catch(function () {
                    toastError('Network error. Please try again.');
                });
        }
    </script>
@endpush

@endsection
