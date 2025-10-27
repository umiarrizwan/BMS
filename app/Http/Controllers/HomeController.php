<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Tag;

class HomeController extends Controller
{
 
    public function index()
    {
        return view('home', [
            // Only get latest 3 blogs for home page
            'blogs' => Blog::latest()->take(3)->get(),
            'categories' => Category::withCount('blogs')->get(),
            'tags' => Tag::all(),
        ]);
    }
}