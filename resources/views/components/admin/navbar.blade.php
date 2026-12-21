<header class="admin-topbar">
    <div class="d-flex align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-light mobile-toggle" id="sidebarToggle" type="button">
                <i class="bi bi-list"></i>
            </button>
        </div>
        <div class="d-flex align-items-center gap-2">
            <div class="dropdown">
                <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle me-1"></i>{{ auth()->user()?->name ?? __('User') }}
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('backend.user.password.edit') }}">Update Password</a></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="d-none d-sm-block">
                @csrf
                <button type="submit" class="btn btn-admin-outline btn-sm">Logout</button>
            </form>
        </div>
    </div>
</header>
