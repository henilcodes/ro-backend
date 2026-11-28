<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;
use Filament\Support\Contracts\HasLabel;

/**
 * Icons the frontend knows how to render (lucide-react names).
 * Keep in sync with front/src/lib/icons.ts.
 */
enum IconOption: string implements HasLabel
{
    use HasOptions;

    case SHIELD = 'Shield';
    case TRUCK = 'Truck';
    case WRENCH = 'Wrench';
    case AWARD = 'Award';
    case SETTINGS = 'Settings';
    case CALENDAR = 'Calendar';
    case REFRESH = 'RefreshCw';
    case FACTORY = 'Factory';
    case USERS = 'Users';
    case LEAF = 'Leaf';
    case DROPLETS = 'Droplets';
    case STAR = 'Star';
    case CHECK = 'CheckCircle2';
    case PHONE = 'Phone';
    case MAIL = 'Mail';
    case MAP_PIN = 'MapPin';
    case CLOCK = 'Clock';
    case HEADPHONES = 'Headphones';
    case SPARKLES = 'Sparkles';
    case GAUGE = 'Gauge';
    case ZAP = 'Zap';
    case HEART = 'Heart';
    case THUMBS_UP = 'ThumbsUp';
    case HOME = 'Home';
    case BUILDING = 'Building2';
    case FLASK = 'FlaskConical';
    case BADGE_CHECK = 'BadgeCheck';
    case FILE = 'FileText';

    public function getLabel(): string
    {
        return match ($this) {
            self::REFRESH => 'Refresh',
            self::CHECK => 'Check Circle',
            self::MAP_PIN => 'Map Pin',
            self::THUMBS_UP => 'Thumbs Up',
            self::BUILDING => 'Building',
            self::FLASK => 'Lab Flask',
            self::BADGE_CHECK => 'Verified Badge',
            self::FILE => 'Document',
            default => $this->value,
        };
    }
}
