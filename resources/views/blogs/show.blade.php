@extends('layouts.app')

@section('title', $blog->title)

@section('content')
<div class="container my-5">
    <div class="card shadow-lg rounded overflow-hidden">
        <div class="card-body">
            {{-- Blog Title --}}
            <h1 class="card-title fw-bold mb-3">{{ $blog->title }}</h1>

            {{-- Author, Category, Date --}}
            <p class="text-muted mb-4">
                By <strong>{{ $blog->user->name ?? 'Unknown' }}</strong> | 
                in <span class="badge bg-secondary">{{ $blog->category->name ?? 'Uncategorized' }}</span> | 
                {{ $blog->created_at->format('M d, Y') }}
            </p>

            {{-- Feature Image --}}
            @if($blog->feature_image)
                <img src="{{ asset('storage/' . $blog->feature_image) }}" 
                     class="card-img-top" 
                     alt="{{ $blog->title }}" 
                     style="max-height: 500px; object-fit: cover;">
            @endif

            {{-- Excerpt --}}
            @if($blog->excerpt)
                <p class="lead fst-italic">{{ $blog->excerpt }}</p>
            @endif

            {{-- Content --}}
            <div class="mb-4 blog-content">
                {!! nl2br(e($blog->content)) !!}
            </div>
            

            {{-- Tags --}}
            @if($blog->tags && $blog->tags->count())
                <div class="mb-4">
                    <strong>Tags:</strong>
                    @foreach($blog->tags as $tag)
            <a href="{{ route('tags.show', $tag) }}" class="badge bg-secondary text-decoration-none me-1">
                {{ $tag->name }}
            </a>
        @endforeach
                </div>
            @endif

            <hr>

            {{-- Actions --}}
            <div class="d-flex gap-2">
                <a href="{{ route('blogs.index') }}" class="btn btn-outline-primary">← Back to Blogs</a>
                @if(Auth::check() && Auth::id() === $blog->user_id)
                    <a href="{{ route('blogs.edit', $blog) }}" class="btn btn-warning">Edit</a>
                    <form action="{{ route('blogs.destroy', $blog) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Delete this blog?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger">Delete</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

<h3 class="mb-4">Comments</h3>

@foreach($blog->comments as $comment)
<div class="card mb-3 shadow-sm">
    <div class="card-body">
        <h6 class="card-title mb-1">
            <strong>{{ $comment->user ? $comment->user->name : 'Guest' }}</strong>
            <small class="text-muted float-end">{{ $comment->created_at->diffForHumans() }}</small>
        </h6>
        <p class="card-text">{{ $comment->content }}</p>

        @if(auth()->check() && (auth()->id() === $comment->user_id || auth()->user()->role === 'admin'))

        <div class="d-flex gap-2">
            <a href="{{ route('comments.edit', $comment->id) }}" class="btn btn-sm btn-warning">Edit</a>

            <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
            </form>
        </div>
        @endif
    </div>
</div>
@endforeach

<h4 class="mt-5 mb-3">Leave a Comment</h4>
@auth
<form action="{{ route('comments.store') }}" method="POST">
    @csrf
    <input type="hidden" name="blog_id" value="{{ $blog->id }}">
    <div class="mb-3">
        <textarea name="content" class="form-control" rows="4" placeholder="Write your comment here..." required></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Submit Comment</button>
</form>
@endauth

<style>
.blog-content img {
    max-width: 100%;
    height: auto;
    margin: 1rem 0;
    border-radius: 8px;
}
.card-title {
    font-size: 2rem;
}
.card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 25px rgba(0,0,0,0.15);
}
</style>
@endsection
