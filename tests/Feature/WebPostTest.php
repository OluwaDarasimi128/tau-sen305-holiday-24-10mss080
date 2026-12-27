<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebPostTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_create_edit_publish_and_delete_a_post(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $data = ['category_id' => $category->id, 'title' => 'My first story', 'body' => 'A local story.', 'status' => 'draft'];

        $this->actingAs($user)->get('/my-posts/create')->assertOk();
        $this->post('/my-posts', $data)->assertRedirect(route('my-posts.index'));
        $post = Post::where('title', 'My first story')->firstOrFail();
        $this->assertSame($user->id, $post->user_id);
        $this->assertNull($post->published_at);
        $this->get('/my-posts')->assertOk()->assertSee('My first story');
        $this->get('/my-posts/'.$post->id.'/edit')->assertOk();

        $data['status'] = 'published';
        $this->put('/my-posts/'.$post->id, $data)->assertRedirect(route('my-posts.index'));
        $this->assertNotNull($post->fresh()->published_at);
        $this->get('/posts/'.$post->slug)->assertOk();
        $this->delete('/my-posts/'.$post->id)->assertRedirect(route('my-posts.index'));
        $this->assertModelMissing($post);
    }

    public function test_non_owner_cannot_modify_or_delete_another_post(): void
    {
        $post = Post::factory()->create();
        $other = User::factory()->create();
        $data = ['category_id' => $post->category_id, 'title' => 'Unauthorized edit', 'body' => 'No.', 'status' => 'published'];

        $this->actingAs($other)->get('/my-posts')->assertDontSee($post->title);
        $this->get('/my-posts/'.$post->id.'/edit')->assertForbidden();
        $this->put('/my-posts/'.$post->id, $data)->assertForbidden();
        $this->delete('/my-posts/'.$post->id)->assertForbidden();
        $this->assertModelExists($post);
    }

    public function test_guest_and_invalid_post_are_rejected(): void
    {
        $this->get('/my-posts')->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->from('/my-posts/create')
            ->post('/my-posts', [])->assertRedirect('/my-posts/create')
            ->assertSessionHasErrors(['title', 'body', 'category_id', 'status']);
    }
}
