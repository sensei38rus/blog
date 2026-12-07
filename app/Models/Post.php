<?php

namespace App\Models;

use App\Enums\CommentStatus;
use App\Enums\PostStatus;
use App\Events\PostPublished;
use App\Events\PostScheduled;
use App\Events\PostUnpublished;
use Carbon\CarbonInterface;
use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable(['user_id', 'title', 'slug', 'excerpt', 'body', 'status', 'published_at'])]
class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => PostStatus::class,
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Post $post): void {
            if (blank($post->slug)) {
                $post->slug = $post->generateSlug();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return HasMany<Comment, $this>
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * @return HasMany<Comment, $this>
     */
    public function approvedComments(): HasMany
    {
        return $this->comments()->where('status', CommentStatus::Approved)->latest();
    }

    /**
     * @param  Builder<Post>  $query
     * @return Builder<Post>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('status', PostStatus::Published)
            ->where(function (Builder $query): void {
                $query->whereNull('published_at')->orWhere('published_at', '<=', now());
            });
    }

    /**
     * @param  Builder<Post>  $query
     * @return Builder<Post>
     */
    public function scopeScheduled(Builder $query): Builder
    {
        return $query->where('status', PostStatus::Scheduled);
    }

    public function isPublished(): bool
    {
        return $this->status === PostStatus::Published;
    }

    public function publish(): void
    {
        if ($this->isPublished()) {
            return;
        }

        $this->forceFill([
            'status' => PostStatus::Published,
            'published_at' => $this->published_at?->isPast() ? $this->published_at : now(),
        ])->save();

        PostPublished::dispatch($this);
    }

    public function unpublish(): void
    {
        if ($this->status === PostStatus::Draft) {
            return;
        }

        $this->forceFill([
            'status' => PostStatus::Draft,
            'published_at' => null,
        ])->save();

        PostUnpublished::dispatch($this);
    }

    public function schedule(CarbonInterface $publishAt): void
    {
        $wasPublished = $this->isPublished();

        $this->forceFill([
            'status' => PostStatus::Scheduled,
            'published_at' => $publishAt,
        ])->save();

        if ($wasPublished) {
            PostUnpublished::dispatch($this);
        }

        PostScheduled::dispatch($this);
    }

    protected function generateSlug(): string
    {
        $base = Str::slug($this->title) ?: 'post';
        $slug = $base;
        $suffix = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($this->exists, fn (Builder $query) => $query->whereKeyNot($this->getKey()))
            ->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
