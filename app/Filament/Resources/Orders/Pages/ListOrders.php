<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Orders\Widgets\OrderStats;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;

class ListOrders extends ListRecords
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
    protected function getHeaderWidgets(): array
    {
        return [
            OrderStats::class,
        ];
    }
    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All'),
            'pending' => Tab::make('Pending')->modifyQueryUsing(fn($query) => $query->where('status', 'pending')),
            'processing' => Tab::make('Processing')->modifyQueryUsing(fn($query) => $query->where('status', 'processing')),
            'shipped' => Tab::make('Shipped')->modifyQueryUsing(fn($query) => $query->where('status', 'shipped')),
            'delivered' => Tab::make('Delivered')->modifyQueryUsing(fn($query) => $query->where('status', 'delivered')),
            'cancelled' => Tab::make('Cancelled')->modifyQueryUsing(fn($query) => $query->where('status', 'cancelled')),
        ];
    }
}
