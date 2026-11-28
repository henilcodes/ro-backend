<?php

namespace App\Filament\Widgets;

use App\Models\OrderItem;
use Carbon\Carbon;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\ChartWidget\Concerns\HasFiltersSchema;

class SalesChart extends ChartWidget
{
    use HasFiltersSchema;
    protected ?string $heading = 'Sales Chart';
    protected static ?int $sort = 2;

    public function getDescription(): ?string
    {
        $filter = $this->filters['filter'] ?? 'weekly';
        $total = $this->calculateTotalSales($filter);
        return 'Total sales: ₹ ' . number_format($total, 2);
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'datalabels' => [
                    'display' => true,
                    'align' => 'top',
                    'anchor' => 'end',
                    'color' => '#111827',
                    'formatter' => RawJs::make('value => value ? value.toLocaleString("en-IN", { maximumFractionDigits: 2 }) : "0"'),
                ],
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',
                    'labels' => [
                        'font' => ['size' => 12],
                        'usePointStyle' => true,
                    ],
                ],
                'tooltip' => [
                    'enabled' => true,
                    'mode' => 'index',
                    'intersect' => false,
                ],
            ],
        ];
    }

    public function filtersSchema(Schema $schema): Schema
    {
        return $schema->schema([
            Select::make('filter')->label('Range')->options($this->getFilterOptions())->native(false)->default('weekly')->live(),
        ]);
    }

    protected function getData(): array
    {
        $filter = $this->filters['filter'] ?? 'weekly';
        [$start, $end, $labels, $keys] = $this->resolveRange($filter);

        $productTotals = array_fill_keys($keys, 0.0);

        $items = OrderItem::query()->whereHas('product')
            ->whereHas('order', function ($query) use ($start, $end) {
                $query->whereIn('status', ['completed', 'pending'])->whereBetween('ordered_at', [$start, $end]);
            })->with(['order:id,ordered_at'])->get(['order_id', 'subtotal']);

        foreach ($items as $item) {
            $orderedAt = $item->order?->ordered_at;
            if (! $orderedAt) {
                continue;
            }
            $key = $this->resolveBucketKey($filter, Carbon::parse($orderedAt));
            if (! array_key_exists($key, $productTotals)) {
                continue;
            }
            $amount = (float) $item->subtotal;
            $productTotals[$key] += $amount;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Products',
                    'data' => array_map(fn($key) => round($productTotals[$key], 2), $keys),
                    'borderColor' => '#2563eb',
                    'backgroundColor' => 'rgba(37, 99, 235, 0.15)',
                    'tension' => 0.3,
                    'pointRadius' => 3,
                    'pointHoverRadius' => 5,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    private function getFilterOptions(): array
    {
        return [
            'weekly' => 'Weekly',
            'monthly' => 'Monthly',
            'yearly' => 'Yearly',
        ];
    }

    private function resolveRange(string $filter): array
    {
        $now = now();
        $labels = [];
        $keys = [];
        if ($filter === 'weekly') {
            $start = $now->copy()->subDays(6)->startOfDay();
            $end = $now->copy()->endOfDay();
            for ($i = 0; $i < 7; $i++) {
                $date = $start->copy()->addDays($i);
                $labels[] = $date->format('D');
                $keys[] = $date->toDateString();
            }
        } elseif ($filter === 'yearly') {
            $start = $now->copy()->startOfYear();
            $end = $now->copy()->endOfYear();

            for ($month = 1; $month <= 12; $month++) {
                $date = Carbon::create($now->year, $month, 1);
                $labels[] = $date->format('M');
                $keys[] = $date->format('Y-m');
            }
        } else {
            $start = $now->copy()->startOfMonth();
            $end = $start->copy()->endOfMonth();
            $daysInMonth = $start->daysInMonth;

            for ($day = 1; $day <= $daysInMonth; $day++) {
                $date = $start->copy()->day($day);
                $labels[] = $date->format('d');
                $keys[] = $date->toDateString();
            }
        }
        return [$start, $end, $labels, $keys];
    }

    private function resolveBucketKey(string $filter, Carbon $date): string
    {
        if ($filter === 'yearly') {
            return $date->format('Y-m');
        }
        return $date->toDateString();
    }

    private function calculateTotalSales(string $filter): float
    {
        [$start, $end] = $this->resolveRange($filter);
        return (float) OrderItem::query()->whereHas('product')->whereHas('order', function ($query) use ($start, $end) {
            $query->whereIn('status', ['completed', 'pending'])->whereBetween('ordered_at', [$start, $end]);
        })->sum('subtotal');
    }
}
