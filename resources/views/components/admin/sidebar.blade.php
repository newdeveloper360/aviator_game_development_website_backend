<aside class="admin-sidebar" id="adminSidebar">
    <a href="{{ route('backend.dashboard') }}" class="admin-brand">
        @php $adminLogo = public_path('logo.png'); @endphp
        @if(file_exists($adminLogo))
            <img src="{{ asset('logo.png') }}" alt="{{ config('app.name') }}" class="admin-logo">
        @else
            <span class="admin-logo-text">Admin</span>
        @endif
    </a>
    <ul class="admin-menu">
        <li>
            <a href="{{ route('backend.dashboard') }}" class="admin-menu-link {{ request()->routeIs('backend.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span>
            </a>
        </li>
        <li>
            <a href="{{ route('backend.blogs.index') }}" class="admin-menu-link {{ request()->routeIs('backend.blogs.*') ? 'active' : '' }}">
                <i class="bi bi-journal-richtext"></i><span>Blogs</span>
            </a>
        </li>
        <li>
            <a href="{{ route('backend.pages.index') }}" class="admin-menu-link {{ request()->routeIs('backend.pages.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text-fill"></i><span>Pages</span>
            </a>
        </li>
        <li>
            <a href="{{ route('backend.faqs.index') }}" class="admin-menu-link {{ request()->routeIs('backend.faqs.*') ? 'active' : '' }}">
                <i class="bi bi-question-circle-fill"></i><span>FAQs</span>
            </a>
        </li>
        <li>
            <a href="{{ route('backend.contacts.index') }}" class="admin-menu-link {{ request()->routeIs('backend.contacts.*') ? 'active' : '' }}">
                <i class="bi bi-chat-left-text-fill"></i><span>Contacts</span>
            </a>
        </li>
        <li>
            <a href="{{ route('backend.settings.edit') }}" class="admin-menu-link {{ request()->routeIs('backend.settings.*') ? 'active' : '' }}">
                <i class="bi bi-gear-fill"></i><span>Settings</span>
            </a>
        </li>
    </ul>
</aside>
