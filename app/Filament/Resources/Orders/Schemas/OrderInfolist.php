<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Order Summary')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('user.name')
                            ->label('Customer')
                            ->placeholder('-'),
                        TextEntry::make('grand_total')
                            ->label('Grand Total')
                            ->formatStateUsing(fn($state) => 'Rp ' . number_format((float) ($state ?? 0), 0, ',', '.'))
                            ->weight('bold'),
                        TextEntry::make('status')
                            ->label('Order Status')
                            ->badge()
                            ->color(fn(string $state): string => match ($state) {
                                'pending' => 'warning',
                                'processing' => 'info',
                                'shipped' => 'primary',
                                'delivered' => 'success',
                                'cancelled' => 'danger',
                                default => 'gray',
                            }),
                        TextEntry::make('payment_method')
                            ->label('Payment Method')
                            ->badge()
                            ->color('gray')
                            ->placeholder('-'),
                        TextEntry::make('payment_status')
                            ->label('Payment Status')
                            ->badge()
                            ->color(fn(string $state): string => match (strtolower($state)) {
                                'paid' => 'success',
                                'pending' => 'warning',
                                'failed' => 'danger',
                                default => 'gray',
                            })
                            ->placeholder('-'),
                        TextEntry::make('currency')
                            ->label('Currency')
                            ->badge()
                            ->color('gray')
                            ->placeholder('-'),
                        TextEntry::make('shipping_method')
                            ->label('Shipping Method')
                            ->placeholder('-'),
                        TextEntry::make('shipping_amount')
                            ->label('Shipping Amount')
                            ->formatStateUsing(fn($state) => 'Rp ' . number_format((float) ($state ?? 0), 0, ',', '.'))
                            ->placeholder('-'),
                        TextEntry::make('created_at')
                            ->label('Order Date')
                            ->dateTime()
                            ->placeholder('-'),
                        TextEntry::make('notes')
                            ->label('Order Notes')
                            ->placeholder('No notes provided')
                            ->columnSpanFull(),
                    ]),
                Section::make('Order Items')
                    ->schema([
                        RepeatableEntry::make('items')
                            ->label('')
                            ->columns(4)
                            ->schema([
                                TextEntry::make('product.name')
                                    ->label('Product'),
                                TextEntry::make('quantity')
                                    ->label('Quantity'),
                                TextEntry::make('unit_amount')
                                    ->label('Unit Price')
                                    ->formatStateUsing(fn($state) => 'Rp ' . number_format((float) ($state ?? 0), 0, ',', '.')),
                                TextEntry::make('total_amount')
                                    ->label('Total Price')
                                    ->formatStateUsing(fn($state) => 'Rp ' . number_format((float) ($state ?? 0), 0, ',', '.'))
                                    ->weight('bold'),
                            ]),
                    ]),
            ]);
    }
}
