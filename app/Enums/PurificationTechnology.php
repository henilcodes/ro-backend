<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;
use Filament\Support\Contracts\HasLabel;

enum PurificationTechnology: string implements HasLabel
{
    use HasOptions;

    case RO = 'RO';
    case UV = 'UV';
    case UF = 'UF';
    case ALKALINE = 'Alkaline';
    case MINERAL = 'Mineral';
    case COPPER = 'Copper';
    case GRAVITY = 'Gravity';

    public function getLabel(): string
    {
        return match ($this) {
            self::RO => 'RO (Reverse Osmosis)',
            self::UV => 'UV (Ultraviolet)',
            self::UF => 'UF (Ultra Filtration)',
            self::ALKALINE => 'Alkaline',
            self::MINERAL => 'Mineral Enhancer',
            self::COPPER => 'Copper',
            self::GRAVITY => 'Gravity',
        };
    }
}
