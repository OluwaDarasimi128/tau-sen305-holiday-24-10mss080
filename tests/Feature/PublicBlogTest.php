<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicBlogTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_displays_only_published_posts_and_filters_by_category_and_search(): void
    {
        $this->seed();

        $this->get('/')->assertOk()
            ->assertSee('Learning Laravel one step at a time')
            ->assertDontSee('Campus project ideas');

        $this->get('/?category=technology&search=Laravel')->assertOk()
            ->assertSee('Learning Laravel one step at a time')
            ->assertDontSee('The value of a quiet morning');
    }

    public function test_published_post_shows_comments_and_draft_returns_not_found(): void
    {
        $this->seed();

        $this->get('/posts/learning-laravel')->assertOk()
            ->assertSee('I like the idea of learning by building.');
        $this->get('/posts/campus-project-ideas')->assertNotFound();
    }

    public function test_home_paginates_posts(): void
    {
        Post::factory()->count(8)->create();

        $this->get('/')->assertOk()->assertViewHas('posts', fn ($posts) => $posts->count() === 6 && $posts->total() === 8);
    }
}
