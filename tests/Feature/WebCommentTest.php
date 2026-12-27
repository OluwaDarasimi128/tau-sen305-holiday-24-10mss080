<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebCommentTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_add_and_delete_own_comment(): void
    {
        $post = Post::factory()->create();
        $reader = User::factory()->create();
        $url = route('posts.show', $post->slug);

        $this->actingAs($reader)->post(route('comments.store', $post->slug), [
            'body' => 'Great story!',
        ])->assertRedirect($url);
        $comment = Comment::where('body', 'Great story!')->firstOrFail();
        $this->assertSame($reader->id, $comment->user_id);
        $this->get($url)->assertOk()->assertSee('Great story!');
        $this->delete(route('comments.destroy', $comment))->assertRedirect($url);
        $this->assertModelMissing($comment);
    }

    public function test_other_users_cannot_delete_comment(): void
    {
        $comment = Comment::factory()->create();
        $this->actingAs(User::factory()->create())
            ->delete(route('comments.destroy', $comment))->assertForbidden();
        $this->assertModelExists($comment);
    }

    public function test_guests_invalid_comments_and_draft_posts_are_rejected(): void
    {
        $post = Post::factory()->create();
        $this->post(route('comments.store', $post->slug), ['body' => 'Hello'])
            ->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())
            ->post(route('comments.store', $post->slug), [])->assertSessionHasErrors('body');
        $draft = Post::factory()->draft()->create();
        $this->post(route('comments.store', $draft->slug), ['body' => 'Hello'])->assertNotFound();
    }
}
