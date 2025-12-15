<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCategories = Category::count();
        $totalPosts = Post::where('user_id', Auth::id())->count();
        return view('admin.dashboard', compact('totalCategories', 'totalPosts'));
    }
}