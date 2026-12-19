<?php

namespace App\Livewire;

use App\Helpers\CartManagement;
use App\Livewire\Partials\Navbar;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Title;
use Livewire\Component;
use RuntimeException;

#[Title('Cart - LaOdeStore')]
class CartPage extends Component
{
    public array $cart_items = [];
    public float $grand_total = 0;

    public function mount(): void
    {
        $this->syncCartState($this->cart_items = CartManagement::getCartItemsFromCookie());
    }

    public function removeItem(int|string $product_id): void
    {
        $items = CartManagement::removeCartItem((int) $product_id);
        $this->syncCartState($items);
    }

    public function increaseQty(int|string $product_id): void
    {
        try {
            $items = CartManagement::incrementQuantity((int) $product_id);
            $this->syncCartState($items);
        } catch (RuntimeException $e) {
            Log::warning('Cart increaseQty rejected: ' . $e->getMessage(), ['product_id' => $product_id]);
            session()->flash('cart_error', $e->getMessage());
        }
    }

    public function decreaseQty(int|string $product_id): void
    {
        $items = CartManagement::decrementQuantity((int) $product_id);
        $this->syncCartState($items);
    }

    public function render()
    {
        return view('livewire.cart-page');
    }

    private function syncCartState(array $items): void
    {
        $this->cart_items = $items;
        $this->grand_total = CartManagement::calculateGrandTotal($items);
        $this->dispatch('cart-updated', total_count: count($items))->to(Navbar::class);
    }
}
