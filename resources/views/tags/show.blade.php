@extends('layouts.app')

@section('title', 'Blogs tagged: ' . $tag->name)

@section('content')
<div class="container my-4">
    <h2 class="mb-4">Blogs tagged: {{ $tag->name }}</h2>

    @forelse($blogs as $blog)
        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                <!-- Blog Title -->
                <h4 class="card-title">
                    <a href="{{ route('blogs.show', $blog) }}">
                        {{ $blog->title }}
                    </a>
                </h4>

                <!-- Meta info -->
                <p class="text-muted mb-2">
                    {{ $blog->created_at->format('M d, Y') }} 
                    | in <strong>{{ $blog->category->name ?? 'Uncategorized' }}</strong>
                    | by {{ $blog->user->name ?? 'Unknown' }}
                </p>

               

                <!-- Excerpt -->
                <p>{{ Str::limit($blog->content, 150, '...') }}</p>

                <!-- Read More -->
                <a href="{{ route('blogs.show', $blog) }}" class="btn btn-primary btn-sm">
    Read More
</a>
            </div>
        </div>
    @empty
        <p class="text-muted">No blogs found for this tag.</p>
    @endforelse
</div>
@endsection
