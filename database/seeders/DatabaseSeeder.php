<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Demonstration data only. Use real, unique passwords outside local development.
        $author = User::firstOrCreate(
            ['email' => 'editor@example.test'],
            ['name' => 'Demo Editor', 'password' => Hash::make('DemoEditor2027!')],
        );
        $reader = User::firstOrCreate(
            ['email' => 'reader@example.test'],
            ['name' => 'Demo Reader', 'password' => Hash::make('DemoReader2027!')],
        );

        $categories = collect([
            'technology' => 'Technology',
            'campus-life' => 'Campus Life',
            'lifestyle' => 'Lifestyle',
        ])->map(fn ($name, $slug) => Category::firstOrCreate(
            ['slug' => $slug],
            ['name' => $name],
        ));

        $articles = [
            ['technology', 'learning-laravel', 'Learning Laravel one step at a time', 'Start with routes and controllers, then build a small project. A working example makes abstract concepts easier to understand.', 'published'],
            ['campus-life', 'better-study-habits', 'Making time for better study habits', 'Choose a clear goal for each study session, take short breaks, and review your notes regularly. Small routines make a difference.', 'published'],
            ['lifestyle', 'a-quiet-morning', 'The value of a quiet morning', 'A simple morning walk can create space to reflect and plan the day. It is worth making time for the small things.', 'published'],
            ['technology', 'building-rest-apis', 'Building useful REST APIs', 'Consistent resources, clear validation and meaningful status codes help applications communicate reliably.', 'published'],
            ['campus-life', 'campus-project-ideas', 'Campus project ideas', 'This is an unpublished draft of ideas for a student project.', 'draft'],
        ];

        foreach ($articles as [$category, $slug, $title, $body, $status]) {
            $post = Post::firstOrNew(['slug' => $slug]);
            if (! $post->exists) {
                $post->fill([
                    'title' => $title,
                    'body' => $body,
                    'status' => $status,
                    'category_id' => $categories[$category]->id,
                ]);
                $post->user()->associate($author);
                $post->published_at = $status === 'published' ? now()->subDay() : null;
                $post->save();
            }

            if ($slug === 'learning-laravel') {
                $comment = $post->comments()->where('user_id', $reader->id)
                    ->where('body', 'I like the idea of learning by building.')->first();

                if (! $comment) {
                    $comment = new Comment(['body' => 'I like the idea of learning by building.']);
                    $comment->post()->associate($post);
                    $comment->user()->associate($reader);
                    $comment->save();
                }
            }
        }
    }
}
