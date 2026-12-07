<?php

namespace App\Enums;

enum PostStatus: string
{
    case Draft = 'draft';
    case Scheduled = 'scheduled';
    case Published = 'published';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Черновик',
            self::Scheduled => 'Запланирован',
            self::Published => 'Опубликован',
        };
    }

    public function isPublished(): bool
    {
        return $this === self::Published;
    }
}
