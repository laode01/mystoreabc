<?php

namespace App\Livewire;

use App\Helpers\CartManagement;
use App\Livewire\Partials\Navbar;
use App\Models\Product;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Products Details - LaOdeStore')]
class ProductDetailPage extends Component
{ 
    public $slug;
    public $quantity = 1;
    public $product;
    public function increment()
    {
        $this->quantity++;
    }
    public function decrement()
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }
    public function addToCart($product_id)
    {
        $total_count = CartManagement::addItemToCartwithQty($product_id,$this->quantity);
        $this->dispatch('update-cart-count', total_count: $total_count)->to(Navbar::class);
        LivewireAlert::title('Added to Cart!')
            ->position('top-end')
            ->toast()
            ->timer(3000)
            ->success()
            ->show();
    }
    public function mount($slug)
    {
        $this->slug = $slug;
        $this->product = Product::where('slug', $this->slug)->firstOrFail();
    }
    public function render()
    {
        return view(
            'livewire.product-detail-page',
            // ['product' => Product::where('slug', $this->slug)->firstOrFail()]
        );
    }
}
