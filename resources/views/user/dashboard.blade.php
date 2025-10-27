@extends('layouts.admin')

@section('title', 'Admin Dashboard')


<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="{{ route('user.dashboard') }}">Moving Blogs</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" 
            aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            
        </button>

        <!-- Collapsible content -->
        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav ms-auto align-items-center">

                <!-- Notification Bell -->
                @auth
                <li class="nav-item dropdown me-3">
                    <a class="nav-link position-relative" href="#" id="notificationsDropdown" role="button" 
                       data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-bell fs-5"></i>
                        @if(auth()->user()->unreadNotifications->count() > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ auth()->user()->unreadNotifications->count() }}
                            </span>
                        @endif
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end p-0 shadow" 
                        aria-labelledby="notificationsDropdown" 
                        style="width: 300px; max-height: 320px; overflow-y: auto;">
                        
                        @forelse(auth()->user()->notifications->take(10) as $notification)
                            <li class="border-bottom {{ $notification->read_at ? '' : 'bg-light' }}">
                                <div class="d-flex justify-content-between align-items-start">
                                    <!-- Notification message -->
                                    <a href="{{ route('admin.notifications.read', $notification->id) }}" 
                                       class="dropdown-item small text-wrap flex-grow-1">
                                        {{ $notification->data['message'] ?? 'New notification' }}<br>
                                        <small class="text-muted">
                                            {{ $notification->created_at->diffForHumans() }}
                                        </small>
                                    </a>

                                    <!-- Clear single notification -->
                                    <form action="{{ route('admin.notifications.clear', $notification->id) }}" method="POST" class="ms-1">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-link text-danger p-0" title="Clear">
                                            <i class="bi bi-x-circle"></i>
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @empty
                            <li class="text-center p-3 text-muted small">No notifications</li>
                        @endforelse

                        @if(auth()->user()->notifications->count() > 0)
                            <li class="d-flex justify-content-between">
                                <!-- Mark all as read -->
                                <a href="{{ route('admin.notifications.markAllRead') }}" 
                                   class="dropdown-item text-primary small w-50 text-center border-end">
                                    Mark all as read
                                </a>

                                <!-- Clear all -->
                                <form action="{{ route('admin.notifications.clearAll') }}" method="POST" class="w-50 text-center">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="dropdown-item text-danger small">
                                        Clear all
                                    </button>
                                </form>
                            </li>
                        @endif
                    </ul>
                </li>
                @endauth

                <!-- User Profile Dropdown -->
                @auth
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        @if(auth()->user()->profile_image)
                            <img src="{{ asset('storage/' . auth()->user()->profile_image) }}" 
                                 alt="Profile" class="rounded-circle me-2" width="35" height="35">
                        @endif
                        <span>{{ auth()->user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a href="{{ route('profile.edit') }}" class="dropdown-item">Profile</a>
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">Logout</button>
                            </form>
                        </li>
                    </ul>
                </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>



<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">


@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Welcome, {{ auth()->user()->name }}</h1>

    <!-- Stats Cards -->
    <div class="row g-3">
        <!-- Total Blogs -->
        <div class="col-12 col-sm-6 col-lg-3">
            <a href="{{ route('blogs.index') }}" class="text-decoration-none">
                <div class="card text-white bg-primary shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">Blogs</h5>
                        <p class="card-text fs-4">{{ $blogs_count ?? 0 }}</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Total Categories -->
        <div class="col-12 col-sm-6 col-lg-3">
            <a href="{{ route('categories.index') }}" class="text-decoration-none">
                <div class="card text-white bg-success shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">Categories</h5>
                        <p class="card-text fs-4">{{ $categories_count ?? 0 }}</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Total Tags -->
        <div class="col-12 col-sm-6 col-lg-3">
            <a href="{{ route('tags.index') }}" class="text-decoration-none">
                <div class="card text-white bg-warning shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">Tags</h5>
                        <p class="card-text fs-4">{{ $tags_count ?? 0 }}</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Users Count -->
        @if(Route::has('user.users.index'))
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card text-white bg-danger shadow-sm h-100">
                
                <div class="card-body">
                    <h5 class="card-title">Users</h5>
                    <p class="card-text fs-4">{{ $users_count ?? 0 }}</p>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Search & Filters -->
    <div class="row g-3 my-3">
        <!-- Search -->
        <div class="col-12 col-md-4">
            <form action="{{ route('user.dashboard') }}" method="GET" class="d-flex">
                <input type="text" name="search" class="form-control me-2"
                    placeholder="Search blogs..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary">Search</button>
            </form>
        </div>

        <!-- Filter by category -->
        <div class="col-12 col-md-4">
            <form action="{{ route('user.dashboard') }}" method="GET">
                <select name="category" class="form-select" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>

        <!-- Sort by date -->
        <div class="col-12 col-md-4">
            <form action="{{ route('user.dashboard') }}" method="GET">
                <select name="sort" class="form-select" onchange="this.form.submit()">
                    <option value="">Sort by Date</option>
                    <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Newest First</option>
                    <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest First</option>
                </select>
            </form>
        </div>
    </div>

   <!-- Recent Blogs Table -->
<div class="card shadow-sm">
    <div class="card-header">Recent Blogs</div>
    <div class="card-body p-0">
        <!-- Responsive table wrapper -->
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>
                            <form id="perPageForm" method="GET" action="{{ route('user.dashboard') }}" class="mb-0">
                                {{-- preserve other query params except perPage & page --}}
                                @foreach(request()->except(['perPage','page']) as $key => $value)
                                    @if(is_array($value))
                                        @foreach($value as $v)
                                            <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                                        @endforeach
                                    @else
                                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                    @endif
                                @endforeach

                                <select name="perPage" id="perPage" aria-label="Items per page" 
                                        class="form-select form-select-sm" 
                                        style="width:auto; display:inline-block;"
                                        onchange="this.form.submit()">
                                    <option value="5" {{ request('perPage') == 5 ? 'selected' : '' }}>5</option>
                                    <option value="10" {{ request('perPage') == 10 ? 'selected' : '' }}>10</option>
                                    <option value="15" {{ request('perPage') == 15 ? 'selected' : '' }}>15</option>
                                     <option value="20" {{ request('perPage') == 20 ? 'selected' : '' }}>20</option>
                                </select>
                            </form>
                        </th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Publish Date</th>
                        <th>Created At</th>
                        <th>Written By</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($blogs as $blog)
                        <tr>
                            <td>{{ $loop->iteration + ($blogs->currentPage() - 1) * $blogs->perPage() }}</td>
                            <td>{{ $blog->title }}</td>
                            <td>{{ $blog->category->name ?? 'Uncategorized' }}</td>

                            <!-- Status -->
                            <td>
                                @if($blog->status === 'published' && $blog->published_at && $blog->published_at->isFuture())
                                    <span class="badge bg-warning text-dark">Scheduled</span>
                                @elseif($blog->status === 'published')
                                    <span class="badge bg-success">Published</span>
                                @elseif($blog->status === 'draft')
                                    <span class="badge bg-secondary">Draft</span>
                                @else
                                    <span class="badge bg-light text-dark">Scheduled</span>
                                @endif
                            </td>

                            <!-- Publish Date -->
                            <td>
                                {{ $blog->published_at ? $blog->published_at->format('M d, Y H:i') : '-' }}
                            </td>

                            <!-- Created At -->
                            <td>{{ $blog->created_at->format('M d, Y') }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                            <div>{{ $blog->user->name ?? 'Unknown' }}</div>
                            </div>
                        </td>
                            <!-- Actions -->
                            <td>
                                <a href="{{ route('blogs.edit', $blog) }}" class="btn btn-sm btn-primary">Edit</a>
                                <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                    
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No blogs found</td>
                        </tr>
                    @endforelse
                    
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="container-fluid py-4">
    <h2 class="mb-4">Statistics</h2>
    <div class="row g-3">
        <!-- Left Column: Member Stats Table -->
        <div class="col-12 col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-secondary text-white fw-bold">
                    Member Blog Statistics
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Member</th>
                                    <th>Blogs Posted</th>
                                    <th>Last Post</th>
                                    <th>Days Since Last Post</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($membersStats as $index => $member)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $member['name'] }}</td>
                                        <td>{{ $member['blogs_count'] }}</td>
                                        <td>{{ $member['last_post_date'] ?? '-' }}</td>
                                        <td>{{ $member['days_since_last_post'] ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">No member data found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: New Users Chart -->
        <div class="col-12 col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-secondary text-white fw-bold">
                    New Users - Last 7 Days
                </div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <canvas id="newUsersChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('newUsersChart').getContext('2d');
const newUsersChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($newUsersStats['dates'] ?? []) !!},
        datasets: [{
            label: 'New Users',
            data: {!! json_encode($newUsersStats['counts'] ?? []) !!},
            backgroundColor: 'rgba(54, 162, 235, 0.7)', // Blue bars
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1,
            borderRadius: 5
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});
</script>


    <!-- Pagination -->
    <div class="mt-3">
        {{ $blogs->links('pagination::bootstrap-5') }}
    </div>
</div>

@endsection

