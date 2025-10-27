@extends(auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.member')
@section('title', 'Tags')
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
 <!-- Search Form -->
    <form method="GET" action="{{ route('tags.index') }}" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search tags..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-primary">Search</button>
        </div>
    </form>
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Tags List</h2>
        @auth
            <!-- Only show add button for logged-in users -->
            <a href="{{ route('tags.create') }}" class="btn btn-primary">+ Add Tag</a>
        @endauth
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($tags->count())
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>
<div class="dropdown d-inline-block ms-2">
    <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" id="perPageDropdown" data-bs-toggle="dropdown" aria-expanded="false">
        {{ $perPage }} <i class="bi bi-chevron-down"></i>
    </button>
    <ul class="dropdown-menu dropdown-menu" aria-labelledby="perPageDropdown">
        <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['per_page' => 2]) }}">2</a></li>
        <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['per_page' => 8]) }}">8</a></li>
        <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['per_page' => 10]) }}">10</a></li>
    </ul>
</div>
</th>
                    <th>Name</th>
                    <th>Created At</th>
                    @auth
                        <th width="200">Actions</th>
                    @endauth
                </tr>
            </thead>
            <tbody>
                @foreach($tags as $tag)
                <tr>
                    <td>{{ $loop->iteration + ($tags->currentPage() - 1) * $tags->perPage() }}</td>
                    <td>
                        <!-- Everyone can click tag name -->
                        <a href="{{ route('tags.show', $tag) }}" class="text-decoration-none">
                            {{ $tag->name }}
                        </a>
                    </td>
                    <td>{{ $tag->created_at->format('d M, Y') }}</td>

                    @auth
                    <td>
                        <a href="{{ route('tags.edit', $tag) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('tags.destroy', $tag) }}" method="POST" 
                              class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                    @endauth
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="alert alert-info">No tags found.</div>
    @endif
</div>

       <!-- Pagination -->

                <div class="mt-3 d-flex justify-content-center">
                    {{ $tags->links('pagination::bootstrap-5') }}
                </div>
@endsection
