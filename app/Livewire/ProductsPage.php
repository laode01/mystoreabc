<?php

namespace App\Livewire;

use App\Helpers\CartManagement;
use App\Livewire\Partials\Navbar;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Log;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use RuntimeException;

#[Title('Products - LaOdeStore')]
class ProductsPage extends Component
{
    use WithPagination;

    #[Url]
    public array $selectedCategories = [];

    #[Url]
    public array $selectedBrands = [];

    #[Url]
    public bool $featured = false;

    #[Url]
    public bool $onSale = false;

    #[Url]
    public string $min_price = '';

    #[Url]
    public string $max_price = '';

    #[Url]
    public string $sort = 'latest';

    public function updatedSelectedCategories(): void
    {
        $this->resetPage();
    }

    public function updatedSelectedBrands(): void
    {
        $this->resetPage();
    }

    public function updatedFeatured(): void
    {
        $this->resetPage();
    }

    public function updatedOnSale(): void
    {
        $this->resetPage();
    }

    public function updatedMinPrice(): void
    {
        $this->resetPage();
    }

    public function updatedMaxPrice(): void
    {
        $this->resetPage();
    }

    public function updatedSort(): void
    {
        $this->resetPage();
    }

    public function addToCart(int $productId): void
    {
        try {
            $cartItems = CartManagement::addItemToCartWithQty($productId, 1);

            $this->dispatch('update-cart-count', total_count: count($cartItems))->to(Navbar::class);

            LivewireAlert::title('Added to Cart!')
                ->position('top-end')
                ->toast()
                ->timer(3000)
                ->success()
                ->show();
        } catch (RuntimeException $e) {
            Log::warning('Add to cart rejected: ' . $e->getMessage(), ['product_id' => $productId]);

            LivewireAlert::title('Gagal menambahkan')
                ->text($e->getMessage())
                ->position('top-end')
                ->toast()
                ->timer(3500)
                ->warning()
                ->show();
        }
    }

    protected function parseCurrency(?string $value): ?float
    {
        if ($value === null || trim($value) === '') {
            return null;
        }

        $clean = preg_replace('/[^0-9]/', '', $value);

        return $clean === '' ? null : (float) $clean;
    }

    public function render()
    {
        $query = Product::query()->where('is_active', 1);

        if (! empty($this->selectedCategories)) {
            $query->whereIn('category_id', $this->selectedCategories);
        }

        if (! empty($this->selectedBrands)) {
            $query->whereIn('brand_id', $this->selectedBrands);
        }

        if ($this->featured) {
            $query->where('is_featured', 1);
        }

        if ($this->onSale) {
            $query->where('on_sale', 1);
        }

        $minPrice = $this->parseCurrency($this->min_price);
        if ($minPrice !== null) {
            $query->where('price', '>=', $minPrice);
        }

        $maxPrice = $this->parseCurrency($this->max_price);
        if ($maxPrice !== null) {
            $query->where('price', '<=', $maxPrice);
        }

        match ($this->sort) {
            'price' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            default => $query->latest(),
        };

        return view('livewire.products-page', [
            'products' => $query->paginate(9),
            'categories' => Category::query()->where('is_active', 1)->get(),
            'brands' => Brand::query()->where('is_active', 1)->get(),
        ]);
    }
}
