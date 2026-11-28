<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum EnquiryType: string implements HasLabel, HasColor, HasIcon
{
    use HasOptions;

    case CONTACT = 'contact';
    case SERVICE_BOOKING = 'service_booking';
    case PRODUCT = 'product';
    case CATALOG = 'catalog';

    public function getLabel(): string
    {
        return match ($this) {
            self::CONTACT => 'Contact Message',
            self::SERVICE_BOOKING => 'Service Booking',
            self::PRODUCT => 'Product Enquiry',
            self::CATALOG => 'Catalog Request',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::CONTACT => 'info',
            self::SERVICE_BOOKING => 'warning',
            self::PRODUCT => 'success',
            self::CATALOG => 'gray',
        };
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::CONTACT => 'heroicon-o-envelope',
            self::SERVICE_BOOKING => 'heroicon-o-wrench-screwdriver',
            self::PRODUCT => 'heroicon-o-shopping-bag',
            self::CATALOG => 'heroicon-o-document-arrow-down',
        };
    }
}
