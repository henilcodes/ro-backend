<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use App\Models\Category;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;

class ListProducts extends ListRecords
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->icon('heroicon-m-plus-circle'),
        ];
    }
    public function getTabs(): array
    {
        $categories = Category::orderBy('name')->limit(10)->pluck('name', 'id')->toArray();
        $tabs = [
            'all' => Tab::make('All'),
        ];
        foreach ($categories as $key => $label) {
            $tabs[$key] = Tab::make(substr($label, 0, 12))->query(fn($query) => $query->whereHas('categories', fn($relationQuery) => $relationQuery->whereKey($key)));
        }
        return $tabs;
    }
}
