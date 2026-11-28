<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Customers\CustomerResource;
use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Products\ProductResource;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;


class DashboardStat extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Products', Product::count())->description('Total products in catalog')->color('success')->icon(Heroicon::ArchiveBox)->url(ProductResource::getUrl('index')),
            Stat::make('Customers', Customer::count())->description('Active customers on record')->color('warning')->icon(Heroicon::UserGroup)->url(CustomerResource::getUrl('index')),
            Stat::make('Orders', Order::whereBetween('ordered_at', [now()->startOfMonth(), now()->endOfMonth()])->count())->description('Total orders in this month')->color('success')->icon(Heroicon::ShoppingBag)->url(OrderResource::getUrl('index')),
        ];
    }

    // /**
    //  * @param class-string $modelClass
    //  */
    // private function getDailyCounts(string $modelClass, int $days = 7): array
    // {
    //     $start = Carbon::now()->subDays($days - 1)->startOfDay();
    //     $end = Carbon::now()->endOfDay();

    //     $countsByDate = $modelClass::query()
    //         ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
    //         ->whereBetween('created_at', [$start, $end])
    //         ->groupBy('date')
    //         ->orderBy('date')
    //         ->pluck('count', 'date')
    //         ->all();

    //     $data = [];
    //     for ($i = 0; $i < $days; $i++) {
    //         $date = $start->copy()->addDays($i)->toDateString();
    //         $data[] = (int) ($countsByDate[$date] ?? 0);
    //     }

    //     return $data;
    // }
}
