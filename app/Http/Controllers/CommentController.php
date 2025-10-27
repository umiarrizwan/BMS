<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Store a new comment (auto-approved)
     */
    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
            'blog_id' => 'required|exists:blogs,id',
        ]);

        Comment::create([
            'blog_id' => $request->blog_id,
            'user_id' => auth()->id(),
            'content' => $request->content,
            'approved' => true, // auto-approved
        ]);

        return redirect()->back()->with('success', 'Comment added successfully!');
    }

    /**
     * Edit a comment (user or admin)
     */
    public function edit(Comment $comment)
    {
        if (auth()->id() === $comment->user_id || auth()->user()->role === 'admin') {
            return view('comments.edit', compact('comment'));
        }

        return back()->with('error', 'Unauthorized action.');
    }

    /**
     * Update a comment (user or admin)
     */
    public function update(Request $request, Comment $comment)
    {
        if (auth()->id() === $comment->user_id || auth()->user()->role === 'admin') {
            $request->validate([
                'content' => 'required|string|max:1000',
            ]);

            $comment->update(['content' => $request->content]);

            return redirect()->back()->with('success', 'Comment updated successfully!');
        }

        return back()->with('error', 'Unauthorized action.');
    }

    /**
     * Delete a comment (user or admin)
     */
    public function destroy(Comment $comment)
    {
        if (auth()->id() === $comment->user_id || auth()->user()->role === 'admin') {
            $comment->delete();
            return back()->with('success', 'Comment deleted successfully!');
        }

        return back()->with('error', 'Unauthorized action.');
    }

    /**
     * Admin view: show all comments
     */
    public function index() // conventional index method for admin routes
    {
        $comments = Comment::latest()->get(); // fetch all comments
        return view('comments.index', compact('comments'));
    }

    /**
     * Optional: user-specific comments view
     */
    public function userIndex()
    {
        $comments = auth()->user()->comments()->latest()->get();
        return view('comments.index', compact('comments'));
    }
}
