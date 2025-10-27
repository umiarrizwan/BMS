<?php
namespace App\Http\Controllers;
use App\Models\Blog;
use App\Models\Category;
use App\Models\User;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\Notifications\NewBlogPosted;
use Illuminate\Support\Facades\Notification;


class BlogController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'show']);
    }

    /**
     * Display a listing of the blogs.
     */
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 5);

        $blogsQuery = Blog::with(['category', 'tags', 'user'])
            ->where('status', 'published')->where(function ($query) {
                $query->whereNull('published_at')->orWhere('published_at', '<=', now());
            });

        if (auth()->check() && auth()->user()->role === 'member') {
            $blogsQuery->where('user_id', auth()->id());
        }

        $blogs = $blogsQuery->latest('published_at')->paginate($perPage);

        $categories = Category::withCount(['blogs' => function ($query) {
            $query->where('status', 'published')->where(function ($q) {
                      $q->whereNull('published_at') ->orWhere('published_at', '<=', now());
                  });

            if (auth()->check() && auth()->user()->role === 'member') {
                $query->where('user_id', auth()->id());
            }
        }])->get();

        $tags = Tag::whereHas('blogs', function ($query) {
            $query->where('status', 'published')
                  ->where(function ($q) {
                      $q->whereNull('published_at')
                        ->orWhere('published_at', '<=', now());
                  });

            if (auth()->check() && auth()->user()->role === 'member') {
                $query->where('user_id', auth()->id());
            }
        })->get();

        return view('home', compact('blogs', 'categories', 'tags', 'perPage'));
    }

    /**
     * Show a single blog.
     */
   public function show($slug)
{
    // Find the blog by slug or ID (more flexible)
    $blog = \App\Models\Blog::where('slug', $slug)
        ->orWhere('id', $slug)
        ->with(['user', 'category', 'tags'])
        ->firstOrFail();

    return view('blogs.show', compact('blog'));
}

    /**
     * Show the form for creating a new blog.
     */
    public function create()
    {
        $categories = Category::all();
        return view('blogs.create', compact('categories'));
    }

    /**
     * Store a newly created blog.
     */
   public function store(Request $request)
{
    $request->validate([
        'title'         => 'required|string|max:255',
        'slug'          => 'required|string|max:255|unique:blogs,slug',
        'category_id'   => 'required|exists:categories,id',
        'content'       => 'required|string',
        'feature_image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        'tags'          => 'nullable|string',
        'excerpt'       => 'nullable|string|max:500',
        'published_at'  => 'nullable|date',
        'status'        => 'nullable|in:draft,scheduled,published',
    ]);

    $status = $request->status ?? 'draft';
    $publishedAt = null;

    // Handle publish or schedule times
    if ($status === 'published') {
        $publishedAt = now();
    } elseif ($status === 'scheduled' && $request->filled('published_at')) {
        $publishedAt = Carbon::parse($request->published_at);
        if ($publishedAt->isPast()) {
            $status = 'published';
        }
    }

    // Create blog
    $blog = Blog::create([
        'title'        => $request->title,
        'slug'         => $request->slug,
        'category_id'  => $request->category_id,
        'excerpt'      => $request->excerpt,
        'content'      => $request->content,
        'user_id'      => Auth::id(),
        'status'       => $status,
        'published_at' => $publishedAt,
    ]);

    // Upload feature image
    if ($request->hasFile('feature_image')) {
        $image = $request->file('feature_image');
        $imageName = time() . '_' . $image->getClientOriginalName();
        $image->storeAs('public/blogs', $imageName);
        $blog->feature_image = 'blogs/' . $imageName;
        $blog->save();
    }

    // Attach tags
    $this->syncTags($request->tags, $blog);

    // 🔔 Notify all admins when a member posts a blog
    if (auth()->user()->role === 'member') {
        $admins = User::where('role', 'admin')->get();
        Notification::send($admins, new NewBlogPosted($blog));
    }

    // Redirect based on role
    return auth()->user()->role === 'member'
        ? redirect()->route('member.dashboard')->with('success', 'Blog created successfully!')
        : redirect()->route('user.dashboard')->with('success', 'Blog created successfully!');
}
    /**
     * Edit blog.
     */
    public function edit($blog)
    {
        $blog = Blog::where('slug', $blog)->orWhere('id', $blog)->firstOrFail();

        if (auth()->user()->role === 'member' && $blog->user_id !== auth()->id()) {
            return redirect()->route('blogs.index')->with('error', 'You can only edit your own blogs.');
        }

        $categories = Category::all();
        $blog->load('tags');

        return view('blogs.edit', compact('blog', 'categories'));
    }

    public function update(Request $request, $blog)
    {
        // Manual find by slug or id
        $blog = Blog::where('slug', $blog)->orWhere('id', $blog)->firstOrFail();

        if (auth()->user()->role === 'member' && $blog->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'title'         => 'required|string|max:255',
            'slug'          => 'required|string|max:255|unique:blogs,slug,' . $blog->id,
            'category_id'   => 'required|exists:categories,id',
            'content'       => 'required|string',
            'feature_image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'tags'          => 'nullable|string',
            'excerpt'       => 'nullable|string|max:500',
            'published_at'  => 'nullable|date',
            'status'        => 'nullable|in:draft,scheduled,published',
        ]);

        $status = $request->status ?? 'draft';
        $publishedAt = null;

        if ($status === 'published') {
            $publishedAt = now();
        } elseif ($status === 'scheduled' && $request->filled('published_at')) {
            $publishedAt = Carbon::parse($request->published_at);
            if ($publishedAt->isPast()) {
                $status = 'published';
            }
        }

        $blog->update([
            'title'        => $request->title,
            'slug'         => $request->slug,
            'category_id'  => $request->category_id,
            'excerpt'      => $request->excerpt,
            'content'      => $request->content,
            'status'       => $status,
            'published_at' => $publishedAt,
        ]);

        if ($request->hasFile('feature_image')) {
            if ($blog->feature_image && Storage::exists('public/' . $blog->feature_image)) {
                Storage::delete('public/' . $blog->feature_image);
            }

            $image = $request->file('feature_image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->storeAs('public/blogs', $imageName);
            $blog->feature_image = 'blogs/' . $imageName;
            $blog->save();
        }

        $this->syncTags($request->tags, $blog);

        return auth()->user()->role === 'member'
            ? redirect()->route('member.dashboard')->with('success', 'Your blog has been updated successfully!')
            : redirect()->route('user.dashboard')->with('success', 'Blog action successful!');
    }

    /**
     * Delete blog.
     */
    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);

        if (auth()->user()->role === 'member' && $blog->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        if ($blog->feature_image && Storage::exists('public/' . $blog->feature_image)) {
            Storage::delete('public/' . $blog->feature_image);
        }

        $blog->delete();

        return redirect()->back()->with('success', 'Blog deleted successfully!');
    }

    /**
     * Sync tags helper.
     */
    protected function syncTags($tagsInput, Blog $blog)
    {
        if (!$tagsInput) {
            $blog->tags()->sync([]);
            return;
        }

        $tagNames = array_map('trim', explode(',', $tagsInput));
        $tagIds = [];

        foreach ($tagNames as $name) {
            if ($name === '') continue;
            $tag = Tag::firstOrCreate(['name' => $name]);
            $tagIds[] = $tag->id;
        }

        $blog->tags()->sync($tagIds);
    }
}
