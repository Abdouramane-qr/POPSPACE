<?php

namespace App\Filament\Widgets;

use App\Models\Payment;
use App\Models\PaymentRequest;
use Filament\Widgets\ChartWidget;

class PaymentsVsWithdrawalsChart extends ChartWidget
{
    protected ?string $heading = 'Paiements vs Retraits (30j)';

    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $start = now()->subDays(30)->startOfDay();

        $earnings = Payment::where('type', 'earning')
            ->where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as day, SUM(amount) as total')
            ->groupBy('day')
            ->orderBy('day')
            ->pluck('total', 'day')
            ->toArray();

        $withdrawals = PaymentRequest::whereIn('status', ['approved', 'paid'])
            ->where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as day, SUM(amount_requested) as total')
            ->groupBy('day')
            ->orderBy('day')
            ->pluck('total', 'day')
            ->toArray();

        $days = collect(range(0, 29))
            ->map(fn ($i) => now()->subDays(29 - $i)->toDateString())
            ->values();

        return [
            'labels' => $days,
            'datasets' => [
                [
                    'label' => 'Gains',
                    'data' => $days->map(fn ($day) => $earnings[$day] ?? 0),
                    'backgroundColor' => '#217EFD55',
                    'borderColor' => '#217EFD',
                ],
                [
                    'label' => 'Retraits approuvés/payés',
                    'data' => $days->map(fn ($day) => $withdrawals[$day] ?? 0),
                    'backgroundColor' => '#F39C1255',
                    'borderColor' => '#F39C12',
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
