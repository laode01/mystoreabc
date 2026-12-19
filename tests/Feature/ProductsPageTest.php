<?php

use App\Livewire\ProductsPage;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

it('sorts products by price ascending on ProductsPage', function () {
    $brand = Brand::create(['name' => 'BrandA', 'slug' => 'branda', 'is_active' => true]);
    $category = Category::create(['name' => 'Phones', 'slug' => 'phones', 'is_active' => true]);

    $expensive = Product::create([
        'brand_id' => $brand->id,
        'category_id' => $category->id,
        'name' => 'Flagship X',
        'slug' => 'flagship-x',
        'price' => 20000000,
        'is_active' => true,
        'in_stock' => true,
    ]);

    $cheap = Product::create([
        'brand_id' => $brand->id,
        'category_id' => $category->id,
        'name' => 'Lite A',
        'slug' => 'lite-a',
        'price' => 3000000,
        'is_active' => true,
        'in_stock' => true,
    ]);

    Livewire::test(ProductsPage::class)
        ->set('sort', 'price')
        ->assertSeeInOrder([$cheap->name, $expensive->name]);
});
