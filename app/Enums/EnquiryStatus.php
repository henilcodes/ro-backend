<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum EnquiryStatus: string implements HasLabel, HasColor
{
    use HasOptions;

    case NEW = 'new';
    case CONTACTED = 'contacted';
    case SCHEDULED = 'scheduled';
    case COMPLETED = 'completed';
    case CLOSED = 'closed';
    case SPAM = 'spam';

    public function getLabel(): string
    {
        return ucfirst($this->value);
    }

    public function getColor(): string
    {
        return match ($this) {
            self::NEW => 'danger',
            self::CONTACTED => 'info',
            self::SCHEDULED => 'warning',
            self::COMPLETED => 'success',
            self::CLOSED, self::SPAM => 'gray',
        };
    }

    /** Statuses that still need someone to act on them. */
    public static function open(): array
    {
        return [self::NEW, self::CONTACTED, self::SCHEDULED];
    }
}
