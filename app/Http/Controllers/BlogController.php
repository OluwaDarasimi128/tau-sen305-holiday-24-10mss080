<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $search = is_string($request->query('search')) ? trim(substr($request->query('search'), 0, 120)) : '';
        $category = is_string($request->query('category')) ? substr($request->query('category'), 0, 120) : '';

        $posts = Post::published()
            ->with(['user', 'category'])
            ->withCount('comments')
            ->when($category !== '', fn ($query) => $query->whereHas('category', fn ($q) => $q->where('slug', $category)))
            ->when($search !== '', fn ($query) => $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")->orWhere('body', 'like', "%{$search}%");
            }))
            ->latest('published_at')
            ->latest('id')
            ->paginate(6)
            ->withQueryString();

        return view('blog.index', [
            'posts' => $posts,
            'categories' => Category::orderBy('name')->get(),
            'search' => $search,
            'category' => $category,
        ]);
    }

    public function show(string $slug): View
    {
        $post = Post::published()->where('slug', $slug)
            ->with(['user', 'category', 'comments' => fn ($query) => $query->with('user')->latest()])
            ->firstOrFail();

        return view('blog.show', compact('post'));
    }
}
