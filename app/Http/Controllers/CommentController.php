<?php

namespace App\Http\Controllers;

use App\Enums\CommentStatus;
use App\Events\CommentSubmitted;
use App\Http\Requests\StoreCommentRequest;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;

class CommentController extends Controller
{
    public function store(StoreCommentRequest $request, Post $post): RedirectResponse
    {
        abort_unless($post->isPublished(), 404);

        $comment = $post->comments()->create([
            ...$request->validated(),
            'status' => CommentStatus::Pending,
        ]);

        CommentSubmitted::dispatch($comment);

        return back()->with('status', 'Комментарий отправлен на модерацию.');
    }
}
