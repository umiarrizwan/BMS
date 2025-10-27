@extends(auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.member')

@section('title', 'Categories')

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand" >Moving Blogs</a>
        <div class="d-flex ms-auto align-items-center">
            @auth
                <div class="dropdown">
                    <a class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        @if(auth()->user()->profile_image)
                            <img src="{{ asset('storage/' . auth()->user()->profile_image) }}" alt="Profile" class="rounded-circle me-2" width="35" height="35">
                        @endif
                        <span>{{ auth()->user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            @endauth
        </div>
    </div>
</nav>

@section('content')
<div class="container mt-4">

    <!-- Search, Add Button & Per Page Dropdown -->
    <div class="row g-2 mb-3 align-items-center">
        <div class="col-12 col-md-6">
            <form method="GET" action="{{ route('categories.index') }}" class="d-flex">
                <input type="text" name="search" class="form-control" placeholder="Search categories..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary ms-2">Search</button>
            </form>
        </div>

        <div class="col-12 col-md-6 d-flex justify-content-md-end gap-2 flex-wrap">
            @auth
                <a href="{{ route('categories.create') }}" class="btn btn-success flex-grow-1 flex-md-grow-0">+ Add Category</a>
            @endauth

               
            </div>
        </div>
    </div>

    @if($categories->count())
        <div class="table-responsive shadow-sm rounded">
            <table class="table table-bordered table-striped align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th><div class="dropdown d-inline-block ms-2">
    <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" id="perPageDropdown" data-bs-toggle="dropdown" aria-expanded="false">
        {{ $perPage }} <i class="bi bi-chevron-down"></i>
    </button>
    <ul class="dropdown-menu dropdown-menu" aria-labelledby="perPageDropdown">
        <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['per_page' => 2]) }}">2</a></li>
        <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['per_page' => 8]) }}">8</a></li>
        <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['per_page' => 10]) }}">10</a></li>
    </ul</th>
                        <th>Name</th>
                        <th>Created At</th>
                        @auth
                            <th width="200">Actions</th>
                        @endauth
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                        <tr>
                            <td>{{ $loop->iteration + ($categories->currentPage() - 1) * $categories->perPage() }}</td>
                            <td><a href="{{ route('categories.show', $category) }}">{{ $category->name }}</a></td>
                            <td>{{ $category->created_at->format('d M, Y') }}</td>
                            @auth
                                <td>
                                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-warning me-1 mb-1">Edit</a>
                                    <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger mb-1" onclick="return confirm('Delete this category?')">Delete</button>
                                    </form>
                                </td>
                            @endauth
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-3 d-flex justify-content-center">
            {{ $categories->links('pagination::bootstrap-5') }}
        </div>
    @else
        <div class="alert alert-info">No categories found.</div>
    @endif
</div>
@endsection
