<?php

namespace App\Filament\Resources\Orders\Widgets;

use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Number;

class OrderStats extends StatsOverviewWidget
{
    protected ?string $heading = 'Order Stats';

    protected function getStats(): array
    {
        $avgPrice = (float) (Order::query()->avg('grand_total') ?? 0);
        return [
            Stat::make('Order Pending', Order::where('status', 'pending')->count())
                ->icon('heroicon-o-clock')
                ->color('warning'),
            Stat::make('Order Processing', Order::where('status', 'processing')->count())
                ->icon('heroicon-o-arrow-path')
                ->color('info'),
            Stat::make('Order Shipped', Order::where('status', 'shipped')->count())
                ->icon('heroicon-o-truck')
                ->color('primary'),
            Stat::make('Average Price', Number::currency($avgPrice, 'IDR', 'id'))
                ->icon('heroicon-o-check-circle')
                ->color('success'),
        ];
    }
}
