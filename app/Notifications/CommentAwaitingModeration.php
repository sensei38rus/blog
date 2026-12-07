<?php

namespace App\Notifications;

use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class CommentAwaitingModeration extends Notification
{
    use Queueable;

    public function __construct(public Comment $comment) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'comment_id' => $this->comment->getKey(),
            'post_title' => $this->comment->post->title,
            'author_name' => $this->comment->author_name,
            'url' => route('admin.comments.index', ['status' => 'pending']),
        ];
    }
}
