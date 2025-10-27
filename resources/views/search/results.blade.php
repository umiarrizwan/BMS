@extends('layouts.app')

@section('title', 'Search Results')

@section('content')
<div class="container my-5">
    <h2>Search results for: "{{ $query }}"</h2>

    @if($blogs->count())
        @foreach($blogs as $blog)
            <div class="card mb-3">
                <div class="card-body">
                    <h5><a href="{{ route('blogs.show', $blog) }}">{{ $blog->title }}</a></h5>
                    <p class="text-muted">
                        Category: {{ $blog->category->name ?? 'Uncategorized' }} |
                        By {{ $blog->user->name ?? 'Unknown' }}
                    </p>
                    <p>{{ Str::limit($blog->excerpt ?? $blog->content, 150) }}</p>
                </div>
            </div>
        @endforeach
        {{ $blogs->links() }}
    @else
        <p class="text-muted">No results found for "{{ $query }}".</p>
    @endif
</div>
@endsection
