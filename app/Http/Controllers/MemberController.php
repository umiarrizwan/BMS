<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Tag;

class MemberController extends Controller
{
    public function __construct()
    {
      
        $this->middleware('auth')->only(['index']);
    }

  
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email|unique:users,email',
            'password'              => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'member', // important!
        ]);

        return redirect()->back()->with('success', 'Account created successfully! Please login.');
    }
 public function index()
{
    $user = auth()->user();
    
      $blogs = Blog::where('user_id', $user->id)->latest()->paginate(5); 
    
    $categories = Category::whereHas('blogs', function($q) use ($user) {
        $q->where('user_id', $user->id); })->get();
    

    $tags = Tag::whereHas('blogs', function($q) use ($user) {
        $q->where('user_id', $user->id);
    })->get();
    
    return view('member.dashboard', compact('user', 'blogs', 'categories', 'tags'));
  
}
}
