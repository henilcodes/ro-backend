<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;
use Filament\Support\Contracts\HasLabel;

enum SocialPlatform: string implements HasLabel
{
    use HasOptions;

    case FACEBOOK = 'facebook';
    case INSTAGRAM = 'instagram';
    case TWITTER = 'twitter';
    case YOUTUBE = 'youtube';
    case LINKEDIN = 'linkedin';

    public function getLabel(): string
    {
        return match ($this) {
            self::TWITTER => 'X (Twitter)',
            self::LINKEDIN => 'LinkedIn',
            self::YOUTUBE => 'YouTube',
            default => ucfirst($this->value),
        };
    }
}
