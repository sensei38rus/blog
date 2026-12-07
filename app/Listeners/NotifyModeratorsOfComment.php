<?php

namespace App\Listeners;

use App\Events\CommentSubmitted;
use App\Models\User;
use App\Notifications\CommentAwaitingModeration;
use Illuminate\Support\Facades\Notification;

class NotifyModeratorsOfComment
{
    public function handle(CommentSubmitted $event): void
    {
        $moderators = User::query()->where('is_admin', true)->get();

        if ($moderators->isEmpty()) {
            return;
        }

        Notification::send($moderators, new CommentAwaitingModeration($event->comment));
    }
}
