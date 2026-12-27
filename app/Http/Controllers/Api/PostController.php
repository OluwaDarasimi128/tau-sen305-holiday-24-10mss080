<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SavePostRequest;
use App\Http\Requests\UpdateApiPostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Services\PostWriter;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class PostController extends Controller
{
    public function store(SavePostRequest $request, PostWriter $writer): JsonResponse
    {
        $post = $writer->create($request->user('api'), $request->validated());

        return (new PostResource($post->load(['user', 'category'])->loadCount('comments')))
            ->response()->setStatusCode(201);
    }

    public function update(UpdateApiPostRequest $request, Post $post, PostWriter $writer): PostResource
    {
        Gate::authorize('update', $post);
        $writer->update($post, $request->validated());

        return new PostResource($post->load(['user', 'category'])->loadCount('comments'));
    }

    public function destroy(Post $post): JsonResponse
    {
        Gate::authorize('delete', $post);
        $post->delete();

        return response()->json(['message' => 'Post deleted.']);
    }
}
