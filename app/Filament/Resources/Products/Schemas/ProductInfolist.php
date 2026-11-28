<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Section::make('Product Details')->columnSpan(['default' => 3, 'lg' => 2])->schema([
                TextEntry::make('name')->weight('bold'),
                TextEntry::make('sku')->label('SKU')->copyable(),
                TextEntry::make('categories.name')->label('Categories')->badge(),
                TextEntry::make('technologies')->badge()->placeholder('—'),
                TextEntry::make('capacity')->placeholder('—'),
                TextEntry::make('warranty')->placeholder('—'),
                TextEntry::make('short_description')->columnSpanFull()->placeholder('—'),
                TextEntry::make('description')->label('Overview')->columnSpanFull()->placeholder('—'),
                TextEntry::make('features')->bulleted()->columnSpanFull()->placeholder('—'),
                KeyValueEntry::make('specifications')->columnSpanFull()->placeholder('—'),
            ])->columns(3),

            Section::make('Status & Pricing')->columnSpan(['default' => 3, 'lg' => 1])->schema([
                IconEntry::make('status')->label('Published')->boolean(),
                IconEntry::make('is_featured')->label('Featured')->boolean(),
                IconEntry::make('in_stock')->label('In stock')->boolean(),
                IconEntry::make('installation_included')->label('Free installation')->boolean(),
                TextEntry::make('selling_price')->label('Selling')->formatStateUsing(fn ($state) => '₹' . number_format((float) $state)),
                TextEntry::make('mrp')->label('MRP')->placeholder('—')->formatStateUsing(fn ($state) => '₹' . number_format((float) $state)),
                TextEntry::make('rating')->formatStateUsing(fn ($state, $record) => "★ {$state} ({$record->review_count} reviews)"),
                TextEntry::make('updated_at')->since(),
            ])->columns(2),

            Section::make('Media')->columnSpanFull()->schema([
                ImageEntry::make('images')->hiddenLabel()->disk('public')->imageHeight(140),
            ])->collapsible(),
        ]);
    }
}
