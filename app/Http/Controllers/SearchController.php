<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\category;
use App\Models\tag;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('q');

        $blogs = Blog::where('title', 'like', "%{$query}%")
            ->orWhere('content', 'like', "%{$query}%")
            ->orWhereHas('category', function ($q) use ($query) 
            {
                $q->where('name', 'like', "%{$query}%");
            })->orWhereHas('tags', function ($q) use ($query) {$q->where('name', 'like', "%{$query}%");})->with('category', 'tags', 'user')->latest()->paginate(3);

        return view('search.results', compact('blogs', 'query'));
    }

    
}
