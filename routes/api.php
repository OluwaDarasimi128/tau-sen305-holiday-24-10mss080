<?php

use App\Http\Controllers\Api\PublicBlogController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/categories', [PublicBlogController::class, 'categories']);
    Route::get('/posts', [PublicBlogController::class, 'posts']);
    Route::get('/posts/{id}', [PublicBlogController::class, 'show'])->whereNumber('id');
});
