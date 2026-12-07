<?php

namespace App\Models;

use App\Enums\CommentStatus;
use App\Events\CommentApproved;
use App\Events\CommentRejected;
use Database\Factories\CommentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['post_id', 'author_name', 'author_email', 'body', 'status', 'moderated_at', 'moderated_by'])]
class Comment extends Model
{
    /** @use HasFactory<CommentFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => CommentStatus::class,
            'moderated_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Post, $this>
     */
    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function moderator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'moderated_by');
    }

    /**
     * @param  Builder<Comment>  $query
     * @return Builder<Comment>
     */
    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', CommentStatus::Approved);
    }

    /**
     * @param  Builder<Comment>  $query
     * @return Builder<Comment>
     */
    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', CommentStatus::Pending);
    }

    public function approve(User $moderator): void
    {
        $this->markAsModerated(CommentStatus::Approved, $moderator);
    }

    public function reject(User $moderator): void
    {
        $this->markAsModerated(CommentStatus::Rejected, $moderator);
    }

    protected function markAsModerated(CommentStatus $status, User $moderator): void
    {
        if ($this->status === $status) {
            return;
        }

        $this->forceFill([
            'status' => $status,
            'moderated_at' => now(),
            'moderated_by' => $moderator->getKey(),
        ])->save();

        if ($status === CommentStatus::Approved) {
            CommentApproved::dispatch($this);

            return;
        }

        CommentRejected::dispatch($this);
    }
}
