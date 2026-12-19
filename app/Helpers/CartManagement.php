<?php

namespace App\Helpers;

use App\Models\Product;
use Illuminate\Support\Facades\Cookie;
use RuntimeException;

class CartManagement
{
    public const COOKIE_NAME = 'cart_items';
    public const COOKIE_MINUTES = 60 * 24 * 30;

    public static function getCartItemsFromCookie(): array
    {
        $raw = Cookie::get(self::COOKIE_NAME);

        if (! is_string($raw) || $raw === '') {
            return [];
        }

        $decoded = json_decode($raw, true);

        if (json_last_error() !== JSON_ERROR_NONE || ! is_array($decoded)) {
            return [];
        }

        $items = [];

        foreach ($decoded as $item) {
            if (! is_array($item) || ! isset($item['product_id'])) {
                continue;
            }

            $productId = (int) $item['product_id'];
            $quantity = (int) ($item['quantity'] ?? 0);
            $unitAmount = (float) ($item['unit_amount'] ?? 0);

            if ($productId <= 0 || $quantity <= 0) {
                continue;
            }

            $items[] = [
                'product_id' => $productId,
                'name' => (string) ($item['name'] ?? ''),
                'image' => isset($item['image']) && is_string($item['image']) ? $item['image'] : null,
                'unit_amount' => max(0.0, $unitAmount),
                'quantity' => $quantity,
                'total_amount' => max(0.0, $unitAmount) * $quantity,
            ];
        }

        return array_values($items);
    }

    public static function addCartItemsToCookie(array $cartItems): void
    {
        $normalized = array_values(array_filter(
            $cartItems,
            fn ($item) => is_array($item) && (int) ($item['product_id'] ?? 0) > 0 && (int) ($item['quantity'] ?? 0) > 0
        ));

        $encoded = json_encode($normalized);

        if ($encoded === false) {
            return;
        }

        Cookie::queue(
            self::COOKIE_NAME,
            $encoded,
            self::COOKIE_MINUTES
        );
    }

    public static function clearCartItems(): void
    {
        Cookie::queue(Cookie::forget(self::COOKIE_NAME));
    }

    public static function addItemToCart(int $productId, ?array $existingItems = null): array
    {
        return self::addItemToCartWithQty($productId, 1, $existingItems);
    }

    public static function addItemToCartWithQty(
        int $productId,
        int $qty = 1,
        ?array $existingItems = null
    ): array {
        $qty = max(1, $qty);
        $product = self::findPurchasableProduct($productId);
        $cartItems = $existingItems ?? self::getCartItemsFromCookie();
        $foundIndex = self::findItemIndex($cartItems, $productId);

        $unitAmount = (float) $product->price;
        $images = is_array($product->images) ? $product->images : [];

        if ($foundIndex !== null) {
            $currentQty = max(0, (int) ($cartItems[$foundIndex]['quantity'] ?? 0));
            $nextQty = self::capQuantityToStock($product, $currentQty + $qty);

            $cartItems[$foundIndex]['name'] = $product->name;
            $cartItems[$foundIndex]['image'] = $images[0] ?? ($cartItems[$foundIndex]['image'] ?? null);
            $cartItems[$foundIndex]['unit_amount'] = $unitAmount;
            $cartItems[$foundIndex]['quantity'] = $nextQty;
            $cartItems[$foundIndex]['total_amount'] = $nextQty * $unitAmount;
        } else {
            $nextQty = self::capQuantityToStock($product, $qty);

            $cartItems[] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'image' => $images[0] ?? null,
                'unit_amount' => $unitAmount,
                'quantity' => $nextQty,
                'total_amount' => $nextQty * $unitAmount,
            ];
        }

        $cartItems = array_values($cartItems);

        if ($existingItems === null) {
            self::addCartItemsToCookie($cartItems);
        }

        return $cartItems;
    }

    public static function incrementQuantity(int $productId, ?array $existingItems = null): array
    {
        return self::addItemToCartWithQty($productId, 1, $existingItems);
    }

    public static function decrementQuantity(int $productId, ?array $existingItems = null): array
    {
        $cartItems = $existingItems ?? self::getCartItemsFromCookie();
        $foundIndex = self::findItemIndex($cartItems, $productId);

        if ($foundIndex === null) {
            return array_values($cartItems);
        }

        $currentQty = (int) ($cartItems[$foundIndex]['quantity'] ?? 0);
        $nextQty = $currentQty - 1;

        if ($nextQty <= 0) {
            unset($cartItems[$foundIndex]);
            $cartItems = array_values($cartItems);
        } else {
            $product = Product::find($productId);
            $unitAmount = $product !== null
                ? (float) $product->price
                : (float) ($cartItems[$foundIndex]['unit_amount'] ?? 0);

            if ($product !== null) {
                $nextQty = self::capQuantityToStock($product, $nextQty);
            }

            $cartItems[$foundIndex]['quantity'] = $nextQty;
            $cartItems[$foundIndex]['unit_amount'] = $unitAmount;
            $cartItems[$foundIndex]['total_amount'] = $nextQty * $unitAmount;
            $cartItems = array_values($cartItems);
        }

        if ($existingItems === null) {
            self::addCartItemsToCookie($cartItems);
        }

        return $cartItems;
    }

    public static function removeCartItem(int $productId, ?array $existingItems = null): array
    {
        $cartItems = $existingItems ?? self::getCartItemsFromCookie();

        $cartItems = array_values(array_filter(
            $cartItems,
            fn ($item) => (int) ($item['product_id'] ?? 0) !== $productId
        ));

        if ($existingItems === null) {
            self::addCartItemsToCookie($cartItems);
        }

        return $cartItems;
    }

    public static function calculateGrandTotal(array $cartItems): float
    {
        return array_sum(array_map(
            fn ($item) => (float) ($item['total_amount'] ?? 0),
            $cartItems
        ));
    }

    private static function findItemIndex(array $cartItems, int $productId): ?int
    {
        foreach ($cartItems as $index => $item) {
            if ((int) ($item['product_id'] ?? 0) === $productId) {
                return (int) $index;
            }
        }

        return null;
    }

    private static function findPurchasableProduct(int $productId): Product
    {
        $product = Product::findOrFail($productId);

        if (isset($product->is_active) && ! (bool) $product->is_active) {
            throw new RuntimeException('Produk sedang tidak aktif.');
        }

        if (isset($product->in_stock) && ! (bool) $product->in_stock) {
            throw new RuntimeException('Stok produk sedang habis.');
        }

        $stockColumn = self::resolveStockValue($product);
        if ($stockColumn !== null && $stockColumn <= 0) {
            throw new RuntimeException('Jumlah stok produk tidak mencukupi.');
        }

        return $product;
    }

    private static function capQuantityToStock(Product $product, int $desiredQty): int
    {
        $desiredQty = max(1, $desiredQty);
        $stockQty = self::resolveStockValue($product);

        if ($stockQty === null) {
            return $desiredQty;
        }

        return max(1, min($desiredQty, $stockQty));
    }

    private static function resolveStockValue(Product $product): ?int
    {
        foreach (['stock', 'stock_quantity', 'qty'] as $column) {
            $attributes = $product->getAttributes();
            if (array_key_exists($column, $attributes) && $attributes[$column] !== null) {
                return max(0, (int) $attributes[$column]);
            }
        }

        return null;
    }
}