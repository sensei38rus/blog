<?php

namespace App\Console\Commands;

use App\Enums\PostStatus;
use App\Models\Post;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('posts:publish-scheduled {--dry-run : Show what would be published without changing anything}')]
#[Description('Publish scheduled posts whose publication time has arrived')]
class PublishScheduledPosts extends Command
{
    public function handle(): int
    {
        $posts = Post::query()
            ->where('status', PostStatus::Scheduled)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->get();

        if ($posts->isEmpty()) {
            $this->info('No posts are due for publication.');

            return self::SUCCESS;
        }

        if ($this->option('dry-run')) {
            $posts->each(fn (Post $post) => $this->line("Would publish: {$post->title}"));

            return self::SUCCESS;
        }

        $posts->each(fn (Post $post) => $post->publish());

        $this->info("Published posts: {$posts->count()}.");

        return self::SUCCESS;
    }
}
