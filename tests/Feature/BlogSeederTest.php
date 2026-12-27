<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeders_create_demo_data_without_duplicates(): void
    {
        $this->seed();
        $this->seed();

        $this->assertSame(2, User::count());
        $this->assertSame(3, Category::count());
        $this->assertSame(5, Post::count());
        $this->assertSame(4, Post::published()->count());
        $this->assertSame(1, Comment::count());
    }
}
