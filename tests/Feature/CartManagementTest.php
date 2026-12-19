<?php

use App\Helpers\CartManagement;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cookie;

uses(RefreshDatabase::class);

it('increments quantity and total amount when the same product is added repeatedly', function () {
    $brand = Brand::create(['name' => 'TestBrand', 'slug' => 'testbrand', 'is_active' => true]);
    $category = Category::create(['name' => 'Laptops', 'slug' => 'laptops', 'is_active' => true]);

    $product = Product::create([
        'brand_id' => $brand->id,
        'category_id' => $category->id,
        'name' => 'Ultrabook Pro',
        'slug' => 'ultrabook-pro',
        'price' => 15000000,
        'is_active' => true,
        'is_featured' => true,
        'in_stock' => true,
        'on_sale' => false,
    ]);

    // 1. Tambah pertama (queue cookie)
    $first = CartManagement::addItemToCart($product->id);
    expect($first)->toHaveCount(1)
        ->and($first[0]['quantity'])->toBe(1);

    $queuedCookie = collect(Cookie::getQueuedCookies())
        ->last(fn($cookie) => $cookie->getName() === CartManagement::COOKIE_NAME);

    expect($queuedCookie)->not->toBeNull();

    // 2. Tambah kedua memakai state keranjang sebelumnya (tanpa swap CookieJar)
    $updated = CartManagement::addItemToCartWithQty($product->id, 1, $first);

    expect($updated)->toHaveCount(1)
        ->and($updated[0]['quantity'])->toBe(2)
        ->and((float) $updated[0]['total_amount'])->toBe(30000000.0);
});
