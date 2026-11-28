<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum PageTemplate: string implements HasLabel, HasColor
{
    use HasOptions;

    case HOME = 'home';
    case ABOUT = 'about';
    case PRODUCTS = 'products';
    case SERVICES = 'services';
    case CONTACT = 'contact';
    case CONTENT = 'content';

    public function getLabel(): string
    {
        return match ($this) {
            self::HOME => 'Home Page',
            self::ABOUT => 'About Page',
            self::PRODUCTS => 'Products Listing',
            self::SERVICES => 'Services & Booking',
            self::CONTACT => 'Contact Page',
            self::CONTENT => 'Content Page (Policy / Custom)',
        };
    }

    public function getColor(): string
    {
        return $this === self::CONTENT ? 'gray' : 'primary';
    }

    /** Frontend route the page is served on. */
    public function path(string $slug): string
    {
        return match ($this) {
            self::HOME => '/',
            self::CONTENT => "/p/{$slug}",
            default => '/' . $this->value,
        };
    }

    /** System pages are required by the frontend and cannot be deleted. */
    public function isSystem(): bool
    {
        return $this !== self::CONTENT;
    }
}
