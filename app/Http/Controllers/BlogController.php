<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::whereNotNull('published_at')
            ->orderBy('published_at', 'desc')
            ->paginate(6);
        
        return view('blog.index', compact('blogs'));
    }

    public function show($slug)
    {
        $blog = Blog::where('slug', $slug)->firstOrFail();

        // ambil artikel lain (kecuali yang sedang dibuka)
        $recentBlogs = Blog::whereNotNull('published_at')
            ->where('id', '!=', $blog->id)
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        // tambahkan url image (kalau ada)
        $blog->image_url = $blog->image 
            ? asset('storage/blogs/' . $blog->image) 
            : null;

        return view('blog.show', compact('blog', 'recentBlogs'));
    }
}
