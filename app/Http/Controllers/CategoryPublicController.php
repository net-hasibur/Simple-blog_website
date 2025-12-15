<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryPublicController extends Controller
{
    public function show($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $posts = $category->posts()->where('status', 'published')->get();
        return view('category.show', compact('category', 'posts'));
    }
}