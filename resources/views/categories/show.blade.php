@extends('layouts.app')

@section('title', $category->name)

@section('content')
<div class="container my-4">
    <h2 class="mb-4">Category: {{ $category->name }}</h2>

    @if($blogs->count())
        <div class="row">
            @foreach($blogs as $blog)
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        
                        <div class="card-body">
                            <h5 class="card-title">{{ $blog->title }}</h5>
                            @if($blog->feature_image)
                            <img src="{{ asset('storage/' . $blog->feature_image) }}" 
                                 class="card-img-top" alt="Blog Image">
                        @endif
                            <p class="card-text">{{ Str::limit($blog->excerpt ?? $blog->content, 100) }}</p>
                            <a href="{{ route('blogs.show', $blog->slug) }}" class="btn btn-primary btn-sm">Read More</a>
                        </div>
                        
                        <div class="card-footer text-muted">
                            By {{ $blog->user->name ?? 'Unknown' }} | {{ $blog->created_at->format('M d, Y') }}
                        </div>
                        
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-3 d-flex justify-content-center">
            {{ $blogs->links('pagination::bootstrap-5') }}
        </div>
    @else
        <div class="alert alert-info">No blogs found in this category.</div>
    @endif
</div>
@endsection
