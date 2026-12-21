@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@php
    $alertErrors = $errors ?? new \Illuminate\Support\ViewErrorBag;
@endphp
@if ($alertErrors->any())
    <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
            @foreach ($alertErrors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
