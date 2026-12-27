<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\PostResource;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PublicBlogController extends Controller
{
    public function categories(): AnonymousResourceCollection
    {
        return CategoryResource::collection(Category::orderBy('name')->get());
    }

    public function posts(Request $request): AnonymousResourceCollection
    {
        $filters = $request->validate([
            'category' => ['nullable', 'string', 'max:120'],
            'search' => ['nullable', 'string', 'max:120'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $category = $filters['category'] ?? '';
        $search = $filters['search'] ?? '';

        $posts = Post::published()->with(['user', 'category'])->withCount('comments')
            ->when($category !== '', fn ($query) => $query->whereHas('category', fn ($q) => $q->where('slug', $category)))
            ->when($search !== '', fn ($query) => $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")->orWhere('body', 'like', "%{$search}%");
            }))
            ->latest('published_at')->latest('id')
            ->paginate($filters['per_page'] ?? 10)->withQueryString();

        return PostResource::collection($posts);
    }

    public function show(string $id): PostResource
    {
        $post = Post::published()->with(['user', 'category', 'comments.user'])
            ->withCount('comments')->findOrFail($id);

        return new PostResource($post);
    }
}
