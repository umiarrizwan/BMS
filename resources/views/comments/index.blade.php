@extends('layouts.admin')
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('user.dashboard') }}">Moving Blogs</a>

        <!-- Collapsible content -->
        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav ms-auto">
                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            @if(auth()->user()->profile_image)
                                <img src="{{ asset('storage/' . auth()->user()->profile_image) }}" 
                                     alt="Profile" class="rounded-circle me-2" width="35" height="35">
                            @endif
                            <span>{{ auth()->user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li class="nav-item mb-2">
                <a href="{{ route('profile.edit') }}" class="dropdown-item text-danger">Profile</a>
            </li>
            
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">Logout</button>
                                </form>
                            </li>
                             
                        </ul>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
@section('content')
<div class="container">
    <h3 class="mb-4">All Comments</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Blog</th>
                <th>Comment</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($comments as $comment)
                <tr>
                    <td>{{ $loop->iteration}}</td>
                    <td>{{ $comment->user ? $comment->user->name : 'Guest' }}</td>
                    <td>{{ $comment->blog->title }}</td>
                    <td>{{ $comment->content }}</td>
                    <td>{{ $comment->created_at->diffForHumans() }}</td>
                    <td class="d-flex gap-2">
                        <a href="{{ route('user.comments.edit', $comment->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('user.comments.destroy', $comment->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this comment?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
