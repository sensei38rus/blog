<?php

namespace App\Enums;

enum CommentStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'На модерации',
            self::Approved => 'Одобрен',
            self::Rejected => 'Отклонён',
        };
    }

    public function isApproved(): bool
    {
        return $this === self::Approved;
    }
}
