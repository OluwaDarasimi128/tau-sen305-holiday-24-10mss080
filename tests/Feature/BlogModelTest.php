<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_posts_and_comments_have_the_correct_relationships(): void
    {
        $author = User::factory()->create();
        $reader = User::factory()->create();
        $category = Category::factory()->create();
        $post = Post::factory()->for($author, 'user')->for($category)->create();
        $comment = Comment::factory()->for($post)->for($reader, 'user')->create();

        $this->assertTrue($post->user->is($author));
        $this->assertTrue($post->category->is($category));
        $this->assertTrue($author->posts->contains($post));
        $this->assertTrue($category->posts->contains($post));
        $this->assertTrue($post->comments->contains($comment));
        $this->assertTrue($comment->post->is($post));
        $this->assertTrue($comment->user->is($reader));
        $this->assertTrue($reader->comments->contains($comment));
    }

    public function test_published_scope_excludes_drafts_and_future_posts(): void
    {
        $published = Post::factory()->create();
        Post::factory()->draft()->create();
        Post::factory()->create(['published_at' => now()->addDay()]);

        $this->assertSame([$published->id], Post::published()->pluck('id')->all());
    }
}
