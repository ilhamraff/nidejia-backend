<?php

namespace App\Filament\Widgets;

use App\Models\Listing;
use App\Models\Transaction;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    private function getPersentage(int $from, int $to)
    {
        return $to - ($from / ($to + $from / 2)) * 100;
    }

    protected function getStats(): array
    {
        $newListing = Listing::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();
        $transaction = Transaction::whereStatus('approved')
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year);
        $prevTransaction = Transaction::whereStatus('approved')
            ->whereMonth('created_at', Carbon::now()->subMonth()->month)
            ->whereYear('created_at', Carbon::now()->subMonth()->year);
        $transactionPercentage = $this->getPersentage(
            $prevTransaction->count(),
            $transaction->count(),
        );
        $revenuePercentage = $this->getPersentage(
            $prevTransaction->sum('total_price'),
            $transaction->sum('total_price'),
        );

        return [
            Stat::make('New Listing of the month', $newListing)
                ->description(' ')
                ->descriptionIcon('heroicon-m-minus')
                ->color('gray'),
            Stat::make('Transaction of the month', $transaction->count())
                ->description(
                    $transactionPercentage > 0
                        ? "{$transactionPercentage}% increased"
                        : "{$transactionPercentage}% decreased",
                )
                ->descriptionIcon(
                    $transactionPercentage > 0
                        ? 'heroicon-m-arrow-trending-up'
                        : 'heroicon-m-arrow-trending-down',
                )
                ->color($transactionPercentage > 0 ? 'success' : 'danger'),
            Stat::make(
                'Revenue of the month',
                '$' . number_format($transaction->sum('total_price'), 2),
            )
                ->description(
                    $revenuePercentage > 0
                        ? "{$revenuePercentage}% increased"
                        : "{$revenuePercentage}% decreased",
                )
                ->descriptionIcon(
                    $revenuePercentage > 0
                        ? 'heroicon-m-arrow-trending-up'
                        : 'heroicon-m-arrow-trending-down',
                )
                ->color($revenuePercentage > 0 ? 'success' : 'danger'),
        ];
    }
}
