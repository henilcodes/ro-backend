<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum CatalogType: string implements HasLabel, HasColor
{
    use HasOptions;

    case CATALOG = 'catalog';
    case BROCHURE = 'brochure';
    case MANUAL = 'manual';
    case PRICE_LIST = 'price_list';
    case CERTIFICATE = 'certificate';

    public function getLabel(): string
    {
        return match ($this) {
            self::CATALOG => 'Product Catalog',
            self::BROCHURE => 'Product Brochure',
            self::MANUAL => 'User Manual',
            self::PRICE_LIST => 'Price List',
            self::CERTIFICATE => 'Certificate',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::CATALOG => 'primary',
            self::BROCHURE => 'info',
            self::MANUAL => 'gray',
            self::PRICE_LIST => 'success',
            self::CERTIFICATE => 'warning',
        };
    }
}
