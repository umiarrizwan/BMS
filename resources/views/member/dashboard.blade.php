@extends('layouts.member')

@section('title', 'Member Dashboard')

<!-- Header / Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('member.dashboard') }}">Moving Blogs</a>


        <!-- Collapsible content -->
        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav ms-auto">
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
                            <li class="nav-item mb-2">
                <a href="{{ route('profile.edit') }}" class="dropdown-item text-danger">Profile</a>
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

@section('content')
<div class="container-fluid">
    <h1>Welcome {{ Auth::user()->name }}</h1>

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

        <!-- Optional Users Count -->
        @if(Route::has('admin.users.index'))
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

                            <!-- Actions -->
<td>
    @if(auth()->user()->role === 'admin' || $blog->user_id === auth()->id())
        <a href="{{ route('blogs.edit', $blog) }}" class="btn btn-sm btn-primary">Edit</a>
        <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-danger"
                onclick="return confirm('Are you sure?')">Delete</button>
        </form>
    @else
        <span class="text-muted">No Actions</span>
    @endif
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



    <!-- Pagination -->
    <div class="mt-3">
        {{ $blogs->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection

