<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Dashboard')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet">
</head>
<body>

<!-- Sidebar + Navbar -->
<div class="d-flex" id="admin-dashboard">

    <!-- Sidebar -->
    <div class="bg-dark text-white p-3" style="width: 250px; min-height: 100vh;">
        <h3 class="fw-bold mb-4">Admin Panel</h3>
        <ul class="nav flex-column">
    <li class="nav-item mb-2">
        <a href="{{ route('user.dashboard') }}" class="nav-link text-white">Dashboard</a>
    </li>
    <li class="nav-item mb-2">
        <a href="{{ route('user.users.index') }}" class="nav-link text-white">Users</a>
    </li>
    <li class="nav-item mb-2">
        <a href="{{ route('user.comments.index') }}" class="nav-link text-white">Comments</a>
    </li>
    <li class="nav-item mb-2">
        <a href="{{ route('blogs.create') }}" class="nav-link text-white">Add New Blogs</a>
    </li>
    <li class="nav-item mb-2">
        <a href="{{ route('categories.index') }}" class="nav-link text-white">Categories</a>
    </li>
    <li class="nav-item mb-2">
        <a href="{{ route('tags.index') }}" class="nav-link text-white">Tags</a>
    </li>
</ul>
    </div>

    <!-- Main Content -->
    <div class="flex-grow-1 p-4 bg-light">
        @yield('content')
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')

</body>
</html>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var perPageForm = document.getElementById('perPageForm');
    var perPageSelect = document.getElementById('perPage');

    // submit when user changes the dropdown
    if (perPageSelect && perPageForm) {
        perPageSelect.addEventListener('change', function () {
            perPageForm.submit();
        });
    }

    // After page loads, if URL contains perPage (or page), remove them from address bar
    // without reloading the page.
    (function removePerPageFromUrl() {
        var params = new URLSearchParams(window.location.search);
        var changed = false;

        if (params.has('perPage')) { params.delete('perPage'); changed = true; }
        if (params.has('page')) { params.delete('page'); changed = true; }

        if (changed) {
            var newSearch = params.toString();
            var newUrl = window.location.pathname + (newSearch ? '?' + newSearch : '');
            history.replaceState({}, '', newUrl);
        }
    })();
});
</script>