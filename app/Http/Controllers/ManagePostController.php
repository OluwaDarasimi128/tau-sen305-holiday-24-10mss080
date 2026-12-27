<?php

namespace App\Http\Controllers;

use App\Http\Requests\SavePostRequest;
use App\Models\Category;
use App\Models\Post;
use App\Services\PostWriter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ManagePostController extends Controller
{
    public function index(Request $request): View
    {
        $posts = $request->user()->posts()->with('category')->latest()->paginate(8);

        return view('manage.index', compact('posts'));
    }

    public function create(): View
    {
        return view('manage.form', ['post' => new Post(), 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(SavePostRequest $request, PostWriter $writer): RedirectResponse
    {
        $writer->create($request->user(), $request->validated());

        return redirect()->route('my-posts.index')->with('success', 'Story saved successfully.');
    }

    public function edit(Post $post): View
    {
        Gate::authorize('update', $post);

        return view('manage.form', ['post' => $post, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(SavePostRequest $request, Post $post, PostWriter $writer): RedirectResponse
    {
        Gate::authorize('update', $post);
        $writer->update($post, $request->validated());

        return redirect()->route('my-posts.index')->with('success', 'Story updated.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        Gate::authorize('delete', $post);
        $post->delete();

        return redirect()->route('my-posts.index')->with('success', 'Story deleted.');
    }
}
