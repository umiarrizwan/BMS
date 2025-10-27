@extends('layouts.app')

@section('title', $title ?? 'Moving Blogs')

@section('content')

@php
    // Ensure variables exist to prevent errors
    $blogs = $blogs ?? collect();
    $categories = $categories ?? collect();
    $tags = $tags ?? collect();
@endphp

<div class="container my-4">
    <div class="row">
        <!-- Blogs Section -->
        <div class="col-lg-8 col-md-12 mb-4">
            <h2 class="mb-3">Latest Blogs</h2>

            @forelse($blogs as $blog)
                <div class="card mb-4 shadow-sm border-0 rounded overflow-hidden">
                    @if(!empty($blog->image))
                        <img src="{{ asset('storage/' . $blog->image) }}" class="card-img-top" alt="{{ $blog->title }}">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">
                            <a href="{{ route('blogs.show', $blog->id) }}" class="text-decoration-none text-dark fw-semibold">
                                {{ $blog->title }}
                            </a>
                        </h5>
                        <p class="text-muted mb-2 small">
                            {{ $blog->created_at->format('M d, Y') }} | 
                            in <strong>{{ $blog->category->name ?? 'Uncategorized' }}</strong>
                        </p>
                        <p class="card-text">{{ Str::limit($blog->content, 180) }}</p>
                        <a href="{{ route('blogs.show', $blog->id) }}" class="btn btn-primary btn-sm shadow-sm">Read More</a>
                    </div>
                </div>
            @empty
                <p class="text-center text-muted">No blogs available at the moment.</p>
            @endforelse

            <!-- Pagination -->
            @if(method_exists($blogs, 'links'))
                <div class="mt-3">
                    {{ $blogs->links() }}
                </div>
            @endif
        </div>

        <!-- Sidebar Section -->
        <div class="col-lg-4 col-md-12">
            <!-- Categories -->
            @if($categories->count())
            <div class="mb-4 p-3 shadow-sm rounded bg-white">
                <h4 class="mb-3">Categories</h4>
                <ul class="list-group list-group-flush">
                    @foreach($categories as $category)
                        <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 py-2">
                            <a href="{{ route('categories.show', $category->id) }}" class="text-decoration-none text-dark">
                                {{ $category->name }}
                            </a>
                            <span class="badge bg-primary rounded-pill">{{ $category->blogs_count ?? 0 }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- Tags -->
            @if($tags->count())
            <div class="p-3 shadow-sm rounded bg-white">
                <h4 class="mb-3">Tags</h4>
                <div class="d-flex flex-wrap gap-2">
                    @foreach($tags as $tag)
                        <a href="{{ route('tags.show', $tag->id) }}" class="badge bg-secondary text-decoration-none px-3 py-2">
                            {{ $tag->name }}
                        </a>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Custom Styles -->
<style>
    /* Card hover effect */
    .card:hover {
        transform: translateY(-5px);
        transition: all 0.3s ease;
        box-shadow: 0 10px 20px rgba(0,0,0,0.12);
    }

    /* Sidebar headings */
    .bg-white h4 {
        font-weight: 600;
        color: #333;
    }

    /* Rounded buttons hover */
    .btn-primary:hover {
        background-color: #5a32a3;
        border-color: #5a32a3;
    }
</style>

@endsection
