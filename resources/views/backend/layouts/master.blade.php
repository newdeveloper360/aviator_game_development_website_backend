<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('backend.dashboard') }}">Admin</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('backend.blogs.index') }}">Blogs</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('backend.pages.index') }}">Pages</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('backend.contacts.index') }}">Contacts</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('backend.settings.edit') }}">Settings</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('backend.user.password.edit') }}">Password</a></li>
                </ul>
                <form action="{{ route('logout') }}" method="POST">@csrf<button class="btn btn-outline-light btn-sm">Logout</button></form>
            </div>
        </div>
    </nav>
    <main class="container py-4">
        <x-alerts />
        @yield('content')
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
