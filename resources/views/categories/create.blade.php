@extends(auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.member')
@section('title', 'Add Category')
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand">Moving Blogs</a>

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
<div class="container my-4">
    <h2>Add New Category</h2>

    <form action="{{ route('categories.store') }}" method="POST">
        @csrf

        {{-- Category Name --}}
        <div class="mb-3">
            <label class="form-label">Category Name</label>
            <input type="text" name="name" class="form-control" 
                   value="{{ old('name') }}" placeholder="Enter category name" required>
            @error('name') 
                <small class="text-danger">{{ $message }}</small> 
            @enderror
        </div>

        {{-- Slug --}}
        <div class="mb-3">
            <label class="form-label">Slug</label>
            <input type="text" name="slug" class="form-control" 
                   value="{{ old('slug') }}" placeholder="Enter slug (e.g., web-development)" required>
            <small class="text-muted">URL-friendly version of category name. Use hyphens, no spaces.</small>
            @error('slug') 
                <small class="text-danger">{{ $message }}</small> 
            @enderror
        </div>

        <button type="submit" class="btn btn-success">Save Category</button>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
