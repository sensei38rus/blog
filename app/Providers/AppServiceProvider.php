<?php

namespace App\Providers;

use App\Enums\CommentStatus;
use App\Models\Comment;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['layouts.app', 'admin._nav'], function ($view): void {
            $user = auth()->user();

            $view->with(
                'pendingCommentsCount',
                $user?->is_admin
                    ? Comment::query()->where('status', CommentStatus::Pending)->count()
                    : 0,
            );
        });
    }
}
