<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Product;
use App\Models\User;
use Filament\Forms\Components\Concerns\CanDisableOptionsWhenSelectedInSiblingRepeaterItems;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\RawJs;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()
                    ->components([
                        Section::make('Order Details')
                            ->components([
                                Select::make('user_id')
                                    ->label('Customer')
                                    ->relationship('user', 'name')
                                    ->required()
                                    ->searchable()
                                    ->preload(),
                                Select::make('payment_method')
                                    ->options([
                                        'stripe' => 'Stripe',
                                        'cod' => 'Cash on Delivery',
                                        'card' => 'Credit Card',
                                        'bank' => 'Bank Transfer',
                                    ])
                                    ->default('stripe')
                                    ->required(),
                                Select::make('payment_status')
                                    ->options([
                                        'pending' => 'Pending',
                                        'paid' => 'Paid',
                                        'unpaid' => 'Unpaid',
                                        'cancelled' => 'Cancelled',
                                    ])
                                    ->default('pending')
                                    ->required(),
                                ToggleButtons::make('status')
                                    ->options([
                                        'pending' => 'Pending',
                                        'processing' => 'Processing',
                                        'shipped' => 'Shipped',
                                        'delivered' => 'Delivered',
                                        'cancelled' => 'Cancelled',
                                    ])
                                    ->colors([
                                        'pending' => 'warning',
                                        'processing' => 'info',
                                        'shipped' => 'success',
                                        'delivered' => 'success',
                                        'cancelled' => 'danger',
                                    ])
                                    ->icons([
                                        'pending' => 'heroicon-m-clock',
                                        'processing' => 'heroicon-m-sparkles',
                                        'shipped' => 'heroicon-m-truck',
                                        'delivered' => 'heroicon-m-check-circle',
                                        'cancelled' => 'heroicon-m-x-circle',
                                    ])
                                    ->default('new')
                                    ->inline()
                                    ->required(),
                                Select::make('currency')
                                    ->options([
                                        'idr' => 'IDR',
                                        'usd' => 'USD',
                                        'eur' => 'EUR',
                                        'gbp' => 'GBP',
                                    ])
                                    ->default('idr')
                                    ->required(),
                                Select::make('shipping_method')
                                    ->options([
                                        'jne' => 'JNE',
                                        'tiki' => 'TIKI',
                                        'pos' => 'POS',
                                        'sicepat' => 'Sicepat',
                                        'j&e' => 'J&E',
                                    ]),
                                Textarea::make('notes')
                                    ->label('Notes')
                                    ->columnSpanFull()
                                    ->rows(3),
                            ])->columns(2),
                        Section::make('Order Items')
                            ->components([
                                Repeater::make('items')
                                    ->relationship()
                                    ->schema([
                                        Select::make('product_id')
                                            ->relationship('product', 'name')
                                            ->searchable()
                                            ->preload()
                                            ->required()
                                            ->distinct()
                                            ->live()
                                            ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                                $product = Product::find($state);
                                                $price = $product?->price ?? 0;
                                                $quantity = (int) ($get('quantity') ?: 1);
                                                $set('unit_amount', $price);
                                                $set('total_amount', $price * $quantity);
                                            })
                                            ->columnSpan(4),
                                        TextInput::make('quantity')
                                            ->label('Quantity')
                                            ->required()
                                            ->numeric()
                                            ->minValue(1)
                                            ->default(1)
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                                $unitAmount = (float) ($get('unit_amount') ?? 0);
                                                $set('total_amount', ((int) $state) * $unitAmount);
                                            })
                                            ->columnSpan(2),
                                        TextInput::make('unit_amount')
                                            ->label('Unit Amount')
                                            ->required()
                                            ->numeric()
                                            ->disabled()
                                            ->dehydrated()
                                            ->default(0)
                                            ->prefix('Rp')
                                            ->columnSpan(3)
                                            ->mask(RawJs::make('$money($input, ",", ".", 0)')),
                                        TextInput::make('total_amount')
                                            ->label('Total Amount')
                                            ->required()
                                            ->numeric()
                                            ->disabled()
                                            ->dehydrated()
                                            ->default(0)
                                            ->prefix('Rp')
                                            ->columnSpan(3)
                                            ->mask(RawJs::make('$money($input, ",", ".", 0)')),
                                    ])->columns(12),
                                Placeholder::make('grand_total_placeholder')
                                    ->label('Grand Total')
                                    ->content(function (Get $get, Set $set) {
                                        $total = 0;
                                        $items = $get('items');
                                        if (is_array($items)) {
                                            foreach ($items as $item) {
                                                $rawAmount = $item['total_amount'] ?? 0;
                                                $cleanAmount = is_numeric($rawAmount)
                                                    ? (float) $rawAmount
                                                    : (float) str_replace(['.', ','], ['', '.'], (string) $rawAmount);
                                                $total += $cleanAmount;
                                            }
                                        }
                                        $set('grand_total', $total);
                                        return 'Rp ' . number_format($total, 0, ',', '.');
                                    }),
                                Hidden::make('grand_total')
                                    ->default(0)
                                    ->dehydrated(),
                            ])
                    ])->columnSpanFull(),
            ]);
    }
}
