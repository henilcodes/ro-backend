<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;

class PaymentChart extends ChartWidget
{
    protected ?string $heading = 'Payment Overview';
    protected ?string $description = 'Tracks paid vs. due totals across recent and older orders so overdue balances stay visible.';
    // protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 3;

    protected function getOptions(): array
    {
        return [
            'plugins' => [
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
    protected function getData(): array
    {
        $labels = ['This Month', '1-3 Months', '3+ Months'];
        $keys = ['current', 'one_three', 'three_plus'];
        $paidTotals = array_fill_keys($keys, 0.0);
        $dueTotals = array_fill_keys($keys, 0.0);
        $now = now();
        $startOfMonth = $now->copy()->startOfMonth();

        $orders = Order::query()->whereIn('status', ['completed', 'pending'])->get(['ordered_at', 'created_at', 'paid_total', 'due_total']);

        foreach ($orders as $order) {
            $date = $order->ordered_at ?? $order->created_at;
            if (! $date) {
                continue;
            }
            $bucket = $this->resolveBucket($date, $startOfMonth, $now);
            $paidTotals[$bucket] += (float) $order->paid_total;
            $dueTotals[$bucket] += (float) $order->due_total;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Paid ',
                    'data' => array_map(fn($key) => round($paidTotals[$key], 2), $keys),
                    'backgroundColor' => '#16a34a',
                    'borderColor' => '#16a34a',
                    'tension' => 0.3,
                ],
                [
                    'label' => 'Due ',
                    'data' => array_map(fn($key) => round($dueTotals[$key], 2), $keys),
                    'backgroundColor' => '#dc2626',
                    'tension' => 0.3,
                    'borderColor' => '#dc2626',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    private function resolveBucket($date, $startOfMonth, $now): string
    {
        if ($date->greaterThanOrEqualTo($startOfMonth)) {
            return 'current';
        }

        $monthsDiff = $date->diffInMonths($now);

        if ($monthsDiff <= 3) {
            return 'one_three';
        }

        return 'three_plus';
    }
}
