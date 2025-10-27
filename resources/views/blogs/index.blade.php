@extends('layouts.app')

@section('title', 'Blogs')

@section('content')
<div class="container my-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>All Blogs</h2>
    </div>
    
    


    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Blog List --}}
    @forelse($blogs as $blog)
        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                {{-- Title --}}
                <h4 class="card-title">
                    <a href="{{ route('blogs.show', $blog) }}" class="text-decoration-none">
                        {{ $blog->title }}
                    </a>
                </h4>

                {{-- Meta Info --}}
                <p class="text-muted">
                    By <strong>{{ $blog->user->name }}</strong> |
                    Category: <span class="badge bg-secondary">{{ $blog->category->name }}</span>
                </p>

                {{-- Feature Image --}}
                @if($blog->feature_image)
                    <img src="{{ asset('storage/' . $blog->feature_image) }}" 
                         class="img-fluid rounded mb-3" 
                         alt="Feature Image">
                @endif

                {{-- Excerpt --}}
                <p>{{ Str::limit($blog->excerpt ?? $blog->content, 150) }}</p>

                {{-- Actions --}}
                <a href="{{ route('blogs.show', $blog) }}" class="btn btn-sm btn-outline-primary">Read More</a>

               @auth
    @if(Auth::id() === $blog->user_id)
        <a href="{{ route('blogs.edit', $blog) }}" class="btn btn-sm btn-warning">Edit</a>
        <a href="{{ route('blog.destroy', $blog->id) }}" class="btn btn-sm btn-warning">Delete</a>

    @endif
@endauth

    {{-- Pagination --}}
   <div class="mt-3 d-flex justify-content-center">
            {{ $blogs->links('pagination::bootstrap-5') }}
        </div>

</div>
@endsection
