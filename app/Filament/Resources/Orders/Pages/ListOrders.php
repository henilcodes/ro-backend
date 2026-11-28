<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;

class ListOrders extends ListRecords
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->icon('heroicon-m-plus-circle'),
        ];
    }
    public function getTabs(): array
    {
        $orderStatus = collect(hcGetLang('order_status'))->mapWithKeys(
            fn($item, $index) => [$index => $item]
        )->toArray();
        foreach ($orderStatus as $key => $label) {
            $tabs[$key] = Tab::make($label)->query(fn($query) => $query->where('status', $key));
        }
        $tabs['all'] = Tab::make('All');
        return $tabs;
    }
}
