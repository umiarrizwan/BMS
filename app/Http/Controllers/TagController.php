<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function __construct()
    {
        // Guests can only view index & show
        $this->middleware('auth')->except(['index', 'show']);
    }

    /**
     * Display a list of tags
     */
   public function index(Request $request)
{
    $search = $request->input('search');
    $perPage = $request->input('per_page', 8);
    $tags = Tag::when($search, function ($query, $search) {
            return $query->where('name', 'like', "%{$search}%");
        })
        ->orderBy('created_at', 'desc')
        ->paginate($perPage)
        ->appends([
            'search' => $search,
            'per_page' => $perPage
        ]);

    return view('tags.index', compact('tags', 'perPage', 'search'));
}


    /**
     * Show form to create a new tag
     */
    public function create()
    {
        return view('tags.create');
    }

    /**
     * Store new tag in database
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:tags,name',
        ]);

        // Slug is automatically generated in the Tag model
        Tag::create([
            'name' => $request->name,
        ]);

        return redirect()->route('tags.index')->with('success', 'Tag created successfully.');
    }

    /**
     * Show a single tag and its blogs
     */
   public function show(Tag $tag)
{
    $blogs = $tag->blogs()  // get related blogs
                 ->where('status', 'published')          // only published
                 ->where('published_at', '<=', now())   // exclude future posts
                 ->orderBy('published_at', 'desc')
                 ->paginate(8);                        // paginate if needed

    return view('tags.show', compact('tag', 'blogs'));
}

    /**
     * Show form to edit a tag
     */
    public function edit(Tag $tag)
    {
        return view('tags.edit', compact('tag'));
    }

    /**
     * Update tag in database
     */
    public function update(Request $request, Tag $tag)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:tags,name,' . $tag->id,
        ]);

        // Slug is automatically updated in the Tag model
        $tag->update([
            'name' => $request->name,
        ]);

        return redirect()->route('tags.index')->with('success', 'Tag updated successfully.');
    }

    /**
     * Delete a tag
     */
    public function destroy(Tag $tag)
    {
        $tag->delete();
        return redirect()->route('tags.index')->with('success', 'Tag deleted successfully.');
    }
    
}
