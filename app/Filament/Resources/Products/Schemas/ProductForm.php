<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Product;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Group::make()
                    ->components([
                        Section::make('Product Information')->schema([

                            TextInput::make('name')
                                ->required()
                                ->autofocus()
                                ->minLength(3)
                                ->maxLength(255)
                                ->live(onBlur: true)
                                ->afterStateUpdated(function ($state, callable $set) {
                                    $set('slug', Str::slug($state));
                                }),
                            TextInput::make('slug')
                                ->disabled()
                                ->dehydrated()
                                ->unique(Product::class, 'slug', ignoreRecord: true),
                            MarkdownEditor::make('description')
                                ->fileAttachmentsDirectory('products')
                                ->default(null)
                                ->columnSpanFull(),
                        ]),
                        Section::make('Image Information')->schema([
                            FileUpload::make('images')
                                ->multiple(true)
                                ->directory('products')
                                ->maxFiles(5)
                                ->reorderable()
                                ->default(null)
                                ->columnSpanFull(),
                        ]),
                    ])->columnSpan(2),
                Group::make()->schema([
                    Section::make('Price Information')->schema([
                        TextInput::make('price')
                            ->required()
                            ->numeric()
                            ->prefix('Rp '),
                    ]),
                    Section::make('Assosiation')->schema([
                        Select::make('category_id')
                            ->preload()
                            ->searchable()
                            ->required()
                            ->relationship('category', 'name'),
                        Select::make('brand_id')
                            ->preload()
                            ->searchable()
                            ->required()
                            ->relationship('brand', 'name'),
                    ]),
                    Section::make('Status')->schema([
                        Toggle::make('in_stock')
                            ->required()
                            ->default(true),
                        Toggle::make('is_active')
                            ->default(true)
                            ->required(),
                        Toggle::make('is_featured')
                            ->default(false)
                            ->required(),
                        Toggle::make('on_sale')
                            ->default(false)
                            ->required(),
                    ]),

                ])->columnSpan(1),
            ]);
    }
}
