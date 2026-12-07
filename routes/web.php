<?php

use App\Http\Controllers\Admin\CommentController as AdminCommentController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');
Route::post('/posts/{post}/comments', [CommentController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('comments.store');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::resource('posts', AdminPostController::class)->except('show');
        Route::patch('posts/{post}/publish', [AdminPostController::class, 'publish'])
            ->name('posts.publish');
        Route::patch('posts/{post}/unpublish', [AdminPostController::class, 'unpublish'])
            ->name('posts.unpublish');

        Route::middleware('admin')->group(function (): void {
            Route::get('comments', [AdminCommentController::class, 'index'])
                ->name('comments.index');
            Route::patch('comments/{comment}/approve', [AdminCommentController::class, 'approve'])
                ->name('comments.approve');
            Route::patch('comments/{comment}/reject', [AdminCommentController::class, 'reject'])
                ->name('comments.reject');
            Route::delete('comments/{comment}', [AdminCommentController::class, 'destroy'])
                ->name('comments.destroy');
        });
    });
