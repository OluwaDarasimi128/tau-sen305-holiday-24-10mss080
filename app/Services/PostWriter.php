<?php

namespace App\Services;

use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Str;

class PostWriter
{
    public function create(User $user, array $data): Post
    {
        $post = $user->posts()->make($data);
        $post->slug = $this->uniqueSlug($data['title']);

        return $this->save($post, $data);
    }

    public function update(Post $post, array $data): Post
    {
        return $this->save($post, $data);
    }

    private function save(Post $post, array $data): Post
    {
        $post->fill($data);
        $post->published_at = $post->status === 'published' ? ($post->published_at ?? now()) : null;
        $post->save();

        return $post;
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::limit(Str::slug($title) ?: 'post', 160, '');

        do {
            $slug = $base.'-'.Str::lower(Str::random(8));
        } while (Post::where('slug', $slug)->exists());

        return $slug;
    }
}
