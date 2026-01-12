<?php

namespace App\Controllers;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BlogController
{
    public function index()
    {
        $blogs = Blog::with(['author', 'category'])
                    ->where('status', 'published')
                    ->orderBy('published_at', 'desc')
                    ->paginate(10);

        return view('blogs.index', compact('blogs'));
    }

    public function show($id)
    {
        $blog = Blog::with(['author', 'category', 'comments'])->findOrFail($id);

        return view('blogs.show', compact('blog'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('blogs.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:draft,published'
        ]);

        $validated['author_id'] = Auth::id();
        
        if ($validated['status'] === 'published') {
            $validated['published_at'] = now();
        }

        Blog::create($validated);

        return redirect()->route('blogs.index')->with('success', 'Blog created successfully!');
    }

    public function edit($id)
    {
        $blog = Blog::findOrFail($id);
        $categories = Category::all();

        // Only allow author to edit their own blog
        if ($blog->author_id !== Auth::id()) {
            abort(403);
        }

        return view('blogs.edit', compact('blog', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $blog = Blog::findOrFail($id);

        // Only allow author to update their own blog
        if ($blog->author_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:draft,published'
        ]);

        if ($validated['status'] === 'published' && !$blog->published_at) {
            $validated['published_at'] = now();
        }

        $blog->update($validated);

        return redirect()->route('blogs.show', $blog->id)->with('success', 'Blog updated successfully!');
    }

    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);

        // Only allow author to delete their own blog
        if ($blog->author_id !== Auth::id()) {
            abort(403);
        }

        $blog->delete();

        return redirect()->route('blogs.index')->with('success', 'Blog deleted successfully!');
    }
}