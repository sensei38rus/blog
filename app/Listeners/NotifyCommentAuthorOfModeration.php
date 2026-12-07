<?php

namespace App\Listeners;

use App\Events\CommentApproved;
use App\Events\CommentRejected;
use App\Mail\CommentModerated;
use App\Models\Comment;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotifyCommentAuthorOfModeration
{
    public function handleCommentApproved(CommentApproved $event): void
    {
        $this->notify($event->comment, approved: true);
    }

    public function handleCommentRejected(CommentRejected $event): void
    {
        $this->notify($event->comment, approved: false);
    }

    private function notify(Comment $comment, bool $approved): void
    {
        Mail::to($comment->author_email)->send(new CommentModerated($comment, $approved));

        Log::info('Comment author notified', [
            'comment_id' => $comment->getKey(),
            'status' => $comment->status->value,
        ]);
    }
}
