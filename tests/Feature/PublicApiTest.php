<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_returns_categories_and_filtered_paginated_posts(): void
    {
        $this->seed();

        $this->getJson('/api/v1/categories')->assertOk()->assertJsonCount(3, 'data');
        $this->getJson('/api/v1/posts?category=technology&search=Laravel&per_page=1')
            ->assertOk()->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Learning Laravel one step at a time')
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.category.slug', 'technology')
            ->assertJsonMissingPath('data.0.author.email');
    }

    public function test_post_detail_contains_comments_but_draft_is_not_public(): void
    {
        $this->seed();
        $published = Post::where('slug', 'learning-laravel')->firstOrFail();
        $draft = Post::where('slug', 'campus-project-ideas')->firstOrFail();

        $this->getJson('/api/v1/posts/'.$published->id)->assertOk()
            ->assertJsonPath('data.comments.0.body', 'I like the idea of learning by building.');
        $this->getJson('/api/v1/posts/'.$draft->id)->assertNotFound();
        $this->getJson('/api/v1/posts/999999')->assertNotFound();
    }

    public function test_invalid_filter_returns_validation_error(): void
    {
        $this->getJson('/api/v1/posts?per_page=100')->assertUnprocessable()
            ->assertJsonValidationErrors('per_page');
    }
}
