<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Database\Eloquent\Builder;

enum ProductSort: string implements HasLabel
{
    use HasOptions;

    case POPULARITY = 'popularity';
    case RATING = 'rating';
    case NEWEST = 'newest';
    case PRICE_ASC = 'price_asc';
    case PRICE_DESC = 'price_desc';
    case NAME = 'name';

    public function getLabel(): string
    {
        return match ($this) {
            self::POPULARITY => 'Popularity',
            self::RATING => 'Top Rated',
            self::NEWEST => 'Newest',
            self::PRICE_ASC => 'Price: Low to High',
            self::PRICE_DESC => 'Price: High to Low',
            self::NAME => 'Name (A-Z)',
        };
    }

    public function apply(Builder $query): Builder
    {
        return match ($this) {
            self::POPULARITY => $query->orderByDesc('review_count'),
            self::RATING => $query->orderByDesc('rating')->orderByDesc('review_count'),
            self::NEWEST => $query->latest(),
            self::PRICE_ASC => $query->orderBy('selling_price'),
            self::PRICE_DESC => $query->orderByDesc('selling_price'),
            self::NAME => $query->orderBy('name'),
        };
    }
}
