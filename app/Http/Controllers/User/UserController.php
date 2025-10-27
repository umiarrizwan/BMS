<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Carbon\Carbon;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show all users (admin panel)
     */
    public function users()
    {
        // Fetch all users, admins + normal
        $allUsers = User::latest()->get(); 
        return view('user.users', compact('allUsers'));
    }

    /**
     * Admin/User dashboard (blogs overview + stats)
     */

public function dashboard(Request $request)
{
    $blogs_count      = Blog::count();
    $categories_count = Category::count();
    $tags_count       = Tag::count();
    $users_count      = User::count();

    $blogs = Blog::with('category', 'user', 'tags');

    if ($request->filled('search')) {
        $blogs->where('title', 'like', '%' . $request->search . '%');
    }

    if ($request->filled('category')) {
        $blogs->where('category_id', $request->category);
    }

    if ($request->filled('tag')) {
        $blogs->whereHas('tags', fn($q) => $q->where('id', $request->tag));
    }

    if ($request->filled('sort') && $request->sort === 'oldest') {
        $blogs->orderBy('created_at', 'asc');
    } else {
        $blogs->latest();
    }

    $perPage = $request->input('perPage', 5);
    if (!in_array($perPage, [2, 4, 5, 10])) $perPage = 5;

    $blogs = $blogs->paginate($perPage)->withQueryString();

    $categories = Category::all();
    $tags       = Tag::all();

    // ----------------------------
    // New Users Statistics (last 7 days)
    // ----------------------------
    $dates = [];
    $counts = [];
    for ($i = 6; $i >= 0; $i--) {
        $date = Carbon::today()->subDays($i);
        $dates[] = $date->format('M d');
        $counts[] = User::whereDate('created_at', $date)->count();
    }

    $newUsersStats = [
        'dates' => $dates,
        'counts' => $counts,
    ];

    // ----------------------------
    // Member Stats for table
    // ----------------------------
    $membersStats = User::withCount('blogs')->get()->map(function ($user) {
        $lastPost = $user->blogs()->latest()->first();
        $lastPostDate = $lastPost ? $lastPost->created_at->format('M d, Y') : null;
        $daysSinceLastPost = $lastPost ? now()->diffInDays($lastPost->created_at) : null;

        return [
            'name' => $user->name,
            'blogs_count' => $user->blogs_count,
            'last_post_date' => $lastPostDate,
            'days_since_last_post' => $daysSinceLastPost,
        ];
    });

    return view('user.dashboard', compact(
        'blogs', 
        'blogs_count', 
        'categories_count', 
        'tags_count', 
        'users_count', 
        'categories', 
        'tags',
        'newUsersStats',
        'membersStats' // <-- pass to Blade
    ));
}
    /**
     * Assign role to a user
     */
public function assignRole(Request $request, User $user)
{
    $request->validate([
        'role' => 'required|in:member,admin',
    ]);

    $user->role = $request->role;
    $user->save();

    return redirect()->back()->with('success', 'User role updated successfully!');
}
    /**
     * Delete a user
     */
    public function destroyUser(User $user)
    {
        $user->delete();
        return redirect()->back()->with('success', 'User deleted successfully.');
    }

    /**
     * Show create user form
     */
    public function createUser()
    {
        return view('user.create');
    }

    /**
     * Store a new user
     */
    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:user,admin',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role,
        ]);

        return redirect()->back()->with('success', 'User created successfully.');
    }

    /**
     * Blog listing with optional filters
     */
    public function index(Request $request)
    {
        $categories = Category::all();
        $blogs = Blog::query();

        if ($request->filled('search')) $blogs->where('title', 'like', '%' . $request->search . '%');
        if ($request->filled('category')) $blogs->where('category_id', $request->category);

        $blogs = $blogs->latest()->paginate(10);

        return view('user.dashboard', compact('blogs', 'categories'));
    }
}
