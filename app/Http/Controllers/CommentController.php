<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public function store(StoreCommentRequest $request, string $slug): RedirectResponse
    {
        $post = Post::published()->where('slug', $slug)->firstOrFail();
        $comment = $post->comments()->make($request->validated());
        $comment->user()->associate($request->user());
        $comment->save();

        return redirect()->route('posts.show', $post->slug)->with('success', 'Comment posted.');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        Gate::authorize('delete', $comment);
        $post = $comment->post;
        $comment->delete();

        if (Post::published()->whereKey($post->id)->exists()) {
            return redirect()->route('posts.show', $post->slug)->with('success', 'Comment deleted.');
        }

        return redirect()->route('home')->with('success', 'Comment deleted.');
    }
}
