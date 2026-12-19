<?php

namespace App\Livewire\Partials;

use App\Helpers\CartManagement;
use Livewire\Attributes\On;
use Livewire\Component;

class Navbar extends Component
{
    public int $total_count = 0;

    public function mount(): void
    {
        $this->total_count = count(CartManagement::getCartItemsFromCookie());
    }

    #[On('update-cart-count')]
    #[On('cart-updated')]
    public function updateCartCount(int $total_count = 0): void
    {
        $this->total_count = max(0, $total_count);
    }

    public function render()
    {
        return view('livewire.partials.navbar');
    }
}
