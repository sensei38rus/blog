<?php

namespace App\Listeners;

use App\Events\PostPublished;
use App\Events\PostScheduled;
use App\Events\PostUnpublished;
use App\Models\Post;
use Illuminate\Support\Facades\Log;

class LogPostStatusChange
{
    public function handlePostScheduled(PostScheduled $event): void
    {
        $this->log($event->post, 'Публикация запланирована');
    }

    public function handlePostPublished(PostPublished $event): void
    {
        $this->log($event->post, 'Публикация опубликована');
    }

    public function handlePostUnpublished(PostUnpublished $event): void
    {
        $this->log($event->post, 'Публикация снята с публикации');
    }

    private function log(Post $post, string $message): void
    {
        Log::info($message, [
            'post_id' => $post->getKey(),
            'slug' => $post->slug,
            'status' => $post->status->value,
            'published_at' => $post->published_at?->toIso8601String(),
        ]);
    }
}
