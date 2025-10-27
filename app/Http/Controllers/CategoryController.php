<?php
namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;
class CategoryController extends Controller
{
    public function __construct()
    {
        // Protect all routes except index & show
        $this->middleware('auth')->except(['index', 'show']);
    }

    /**
     * Show all categories
     */
public function index(Request $request)
{
    $search = $request->input('search');
    $perPage = $request->input('per_page', 8); // Default 8 per page

    $categories = Category::when($search, function ($query, $search) {
            return $query->where('name', 'like', "%{$search}%");
        })
        ->orderBy('created_at', 'desc')
        ->paginate($perPage)
        ->appends([
            'search' => $search, 
            'per_page' => $perPage 
        ]);

    return view('categories.index', compact('categories', 'perPage', 'search'));
}
public function category($id)
{
    $category = Category::findOrFail($id);

    $posts = Blog::where('category_id', $category->id)
                 ->where('status', 'published')               // only published posts
                 ->where('published_at', '<=', now())        // only past or current posts
                 ->paginate(8);

    return view('blogs.index', compact('posts', 'category'));
}


    /**
     * Show single category (manual slug)
     */
    public function show(Category $category)
{
    $blogs = $category->blogs()
                      ->where('status', 'published')
                      ->where('published_at', '<=', now())
                      ->orderBy('published_at', 'desc')
                      ->paginate(8);

    return view('categories.show', compact('category', 'blogs'));
}

    /**
     * Show form to create category
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store new category
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'slug' => 'required|string|max:255|unique:categories,slug',
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => $request->slug, 
        ]);

        return redirect()->route('categories.index')->with('success', 'Category created successfully.');
    }
    

    /**
     * Show form to edit category
     */
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    /**
     * Update category
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'slug' => 'required|string|max:255|unique:categories,slug,' . $category->id,
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => $request->slug, // manual slug
        ]);

        return redirect()->route('categories.index')->with('success', 'Category updated successfully!');
    }

    /**
     * Delete category
     */
    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Category deleted successfully.');
    }
}
