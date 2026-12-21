@extends('layout.backend')

@section('content')
<h1 class="h3 mb-3">Update Password</h1>
<x-admin.card>
    <form action="{{ route('backend.user.password.update') }}" method="POST">
        @csrf
        <div class="form-section-card mb-3">
            <div class="form-section-title">Security Settings</div>
            <div class="form-section-body">
                <div class="mb-3"><label class="form-label">Current Password</label><input type="password" name="current_password" class="form-control" placeholder="Current password" required></div>
                <div class="mb-3"><label class="form-label">New Password</label><input type="password" name="new_password" class="form-control" placeholder="New password" required></div>
                <div class="mb-0"><label class="form-label">Confirm Password</label><input type="password" name="new_password_confirmation" class="form-control" placeholder="Confirm new password" required></div>
            </div>
        </div>
        <button class="btn btn-admin-primary">Submit</button>
    </form>
</x-admin.card>
@endsection
