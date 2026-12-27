<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\PublicBlogController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/categories', [PublicBlogController::class, 'categories']);
    Route::get('/posts', [PublicBlogController::class, 'posts']);
    Route::get('/posts/{id}', [PublicBlogController::class, 'show'])->whereNumber('id');

    Route::prefix('auth')->group(function () {
        Route::middleware('throttle:10,1')->group(function () {
            Route::post('/register', [AuthController::class, 'register']);
            Route::post('/login', [AuthController::class, 'login']);
        });

        Route::middleware('auth:api')->group(function () {
            Route::get('/me', [AuthController::class, 'me']);
            Route::post('/refresh', [AuthController::class, 'refresh']);
            Route::post('/logout', [AuthController::class, 'logout']);
        });
    });

    Route::middleware('auth:api')->group(function () {
        Route::post('/posts', [PostController::class, 'store']);
        Route::match(['put', 'patch'], '/posts/{post}', [PostController::class, 'update'])->whereNumber('post');
        Route::delete('/posts/{post}', [PostController::class, 'destroy'])->whereNumber('post');
        Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->whereNumber('post');
        Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->whereNumber('comment');
    });
});
