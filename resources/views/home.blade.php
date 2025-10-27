@extends('layouts.app')

@section('title', 'Moving Blogs')

@section('content')

<!-- Hero/Banner Section -->
<div class="text-white text-center py-5 mb-5 rounded" style="background: linear-gradient(135deg,#000000,#010213);">
    <div class="container">
        <h1 class="display-4 fw-bold">Moving Blogs</h1>
        <p class="lead">Read the latest blogs, explore categories, and stay updated!</p>
        <div class="mt-3 d-flex justify-content-center gap-2 flex-wrap">
            <a href="{{ route('blogs.index') }}" class="btn btn-light btn-lg shadow-sm">Explore Blogs</a>
        </div>
    </div>
</div>

<div class="container">

    <!-- Search Bar -->
    <div class="row mb-4">
        <div class="col-md-12">
            <form action="{{ route('search') }}" method="GET" class="d-flex">
                <input type="text" name="q" class="form-control form-control-lg shadow-sm"
                       placeholder="Search blogs, categories, or tags..." value="{{ request('q') }}" required>
                <button type="submit" class="btn btn-primary btn-lg ms-2 shadow-sm">
                    Search
                </button>
            </form>
        </div>
    </div>

    <div class="row">
        <!-- Blogs Section -->
        <div class="col-lg-8 col-md-12 mb-4">
            
            <h2 class="mb-3">Latest Blogs</h2>

            @forelse($blogs as $blog)
                <div class="card mb-4 shadow-sm border-0 rounded overflow-hidden">
                    <div class="card-body">
                        <h5 class="card-title">
                            <a href="{{ route('blogs.show', $blog) }}" class="text-decoration-none text-dark fw-semibold">
                                {{ $blog->title }}
                            </a>
                        </h5>
                        
                        <p class="text-muted mb-2 small">
                            {{ $blog->created_at->format('M d, Y') }} | 
                            in <strong>{{ $blog->category->name ?? 'Uncategorized' }}</strong>
                        </p>

                        @if(isset($blog->feature_image) && $blog->feature_image)
                            <img src="{{ asset('storage/' . $blog->feature_image) }}" 
                                 class="card-img-top mb-2" 
                                 alt="{{ $blog->title }}" 
                                 style="max-height: 300px; object-fit: cover;">
                        @endif

                        <p class="card-text">{{ Str::limit($blog->excerpt ?? $blog->content, 180) }}</p>
                        
                        <a href="{{ route('blogs.show', $blog) }}" class="btn btn-primary btn-sm shadow-sm">Read More</a>
                    </div>
                </div>
            @empty
                <p class="text-center text-muted">No blogs found.</p>
            @endforelse

            <!-- Pagination -->
            @if(method_exists($blogs, 'links'))
                <div class="mt-3 d-flex justify-content-center">
                    {{ $blogs->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4 col-md-12">
            <!-- Categories -->
            <div class="mb-4 p-3 shadow-sm rounded bg-white">
                <h4 class="mb-3">Categories</h4>
                @if($categories->count())
                    <ul class="list-group list-group-flush">
                        @foreach($categories as $category)
                            <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 py-2">
                                <a href="{{ route('categories.show', $category) }}" class="text-decoration-none text-dark">
                                    {{ $category->name }}
                                </a>
                                <span class="badge bg-primary rounded-pill">{{ $category->blogs_count ?? 0 }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p>No categories found.</p>
                @endif
            </div>

            <!-- Tags -->
            <div class="p-3 shadow-sm rounded bg-white">
                <h4 class="mb-3">Tags</h4>
                @if($tags->count())
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($tags as $tag)
                            <a href="{{ route('tags.show', $tag) }}" class="badge bg-secondary text-decoration-none px-3 py-2">
                                {{ $tag->name }}
                            </a>
                        @endforeach
                    </div>
                @else
                    <p>No tags found.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Custom Styles -->
<style>
    .card:hover {
        transform: translateY(-5px);
        transition: all 0.3s ease;
        box-shadow: 0 10px 20px rgba(0,0,0,0.12);
    }

    .bg-white h4 {
        font-weight: 600;
        color: #333;
    }

    .btn-primary:hover {
        background-color: #5a32a3;
        border-color: #5a32a3;
    }

    form input[name="q"] {
        border-radius: 0.375rem;
    }

    form button {
        border-radius: 0.375rem;
    }

    @media (max-width: 768px) {
        form {
            flex-direction: column;
        }
        form button {
            margin-top: 0.5rem;
            width: 100%;
        }
    }
</style>

@endsection
