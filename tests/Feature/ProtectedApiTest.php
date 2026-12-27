<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use PHPOpenSourceSaver\JWTAuth\JWT;
use Tests\TestCase;

class ProtectedApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['jwt.secret' => str_repeat('t', 64)]);
    }

    private function resetAuthState(): void
    {
        Auth::forgetGuards();
        Auth::shouldUse('web');
        app(JWT::class)->unsetToken();
    }

    private function headersFor(User $user): array
    {
        $this->resetAuthState();
        $token = Auth::guard('api')->login($user);
        $this->resetAuthState();

        return ['Authorization' => 'Bearer '.$token];
    }

    public function test_guest_receives_401_and_invalid_post_returns_422(): void
    {
        $this->postJson('/api/v1/posts', [])->assertUnauthorized();
        $headers = $this->headersFor(User::factory()->create());
        $this->postJson('/api/v1/posts', [], $headers)->assertUnprocessable()
            ->assertJsonValidationErrors(['title', 'body', 'status', 'category_id']);
    }

    public function test_owner_can_create_patch_publish_and_delete_post_with_jwt(): void
    {
        $owner = User::factory()->create();
        $category = Category::factory()->create();
        $headers = $this->headersFor($owner);

        $id = $this->postJson('/api/v1/posts', [
            'category_id' => $category->id,
            'title' => 'JWT story',
            'body' => 'The protected API works.',
            'status' => 'draft',
        ], $headers)->assertCreated()->assertJsonPath('data.author.id', $owner->id)
            ->json('data.id');
        $this->resetAuthState();
        $this->getJson('/api/v1/posts/'.$id)->assertNotFound();

        $this->resetAuthState();
        $this->patchJson('/api/v1/posts/'.$id, ['status' => 'published'], $headers)
            ->assertOk()->assertJsonPath('data.status', 'published');
        $this->resetAuthState();
        $this->getJson('/api/v1/posts/'.$id)->assertOk()->assertJsonPath('data.title', 'JWT story');

        $this->resetAuthState();
        $this->deleteJson('/api/v1/posts/'.$id, [], $headers)->assertOk();
        $this->assertDatabaseMissing('posts', ['id' => $id]);
    }

    public function test_non_owner_cannot_edit_or_delete_post(): void
    {
        $post = Post::factory()->create();
        $headers = $this->headersFor(User::factory()->create());

        $this->patchJson('/api/v1/posts/'.$post->id, ['title' => 'Not my story'], $headers)->assertForbidden();
        $this->resetAuthState();
        $this->deleteJson('/api/v1/posts/'.$post->id, [], $headers)->assertForbidden();
        $this->assertModelExists($post);
    }

    public function test_comment_creation_and_owner_only_deletion(): void
    {
        $post = Post::factory()->create();
        $reader = User::factory()->create();
        $ownerHeaders = $this->headersFor($reader);
        $id = $this->postJson('/api/v1/posts/'.$post->id.'/comments', ['body' => 'API comment'], $ownerHeaders)
            ->assertCreated()->assertJsonPath('data.author.id', $reader->id)->json('data.id');

        $otherHeaders = $this->headersFor(User::factory()->create());
        $this->deleteJson('/api/v1/comments/'.$id, [], $otherHeaders)->assertForbidden();
        $this->resetAuthState();
        $this->deleteJson('/api/v1/comments/'.$id, [], $ownerHeaders)->assertOk();
        $this->assertDatabaseMissing('comments', ['id' => $id]);
    }
}
