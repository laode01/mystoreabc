<?php

namespace App\Filament\Resources\Brands\Schemas;

use App\Models\Brand;
use App\Models\Category;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class BrandForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make()
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('name')
                                ->required()
                                ->maxLength(255)
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn($state, Set $set) => $set('slug', Str::slug($state))),
                            TextInput::make('slug')
                                ->maxLength(255)
                                ->disabled()
                                ->dehydrated()
                                ->required()
                                ->unique(Brand::class, 'slug', ignoreRecord: true),
                        ]),
                        FileUpload::make('image')
                            ->image()
                            ->directory('brands'),
                        Toggle::make('is_active')
                            ->required()
                            ->default(true),
                    ])
            ]);
    }
}
