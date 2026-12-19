<div>
    <div class="w-full max-w-[85rem] py-10 px-4 sm:px-6 lg:px-8 mx-auto">
        <section class="py-10 bg-gray-50 font-poppins dark:bg-gray-800 rounded-lg">
            <div class="px-4 py-4 mx-auto max-w-7xl lg:py-6 md:px-6">
                <div class="flex flex-wrap mb-12 -mx-3">
                    <!-- Sidebar Filter -->
                    <div class="w-full px-3 lg:w-1/4">
                        <!-- Categories -->
                        <div
                            class="p-4 mb-5 bg-white border border-gray-200 rounded-lg dark:border-gray-700 dark:bg-gray-900">
                            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-300">Categories</h2>
                            <div class="w-16 pb-2 mb-6 border-b border-rose-600 dark:border-gray-500"></div>
                            <ul>
                                @foreach ($categories as $cat)
                                    <li class="mb-4" wire:key="cat-{{ $cat->id }}">
                                        <label for="cat_{{ $cat->slug }}"
                                            class="flex items-center cursor-pointer text-gray-700 dark:text-gray-300">
                                            <input type="checkbox"
                                                class="w-4 h-4 mr-2 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                                wire:model.live="selectedCategories" value="{{ $cat->id }}"
                                                id="cat_{{ $cat->slug }}">
                                            <span class="text-lg">{{ $cat->name }}</span>
                                        </label>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <!-- Brands -->
                        <div
                            class="p-4 mb-5 bg-white border border-gray-200 rounded-lg dark:bg-gray-900 dark:border-gray-700">
                            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-300">Brand</h2>
                            <div class="w-16 pb-2 mb-6 border-b border-rose-600 dark:border-gray-500"></div>
                            <ul>
                                @foreach ($brands as $b)
                                    <li class="mb-4" wire:key="brand-{{ $b->id }}">
                                        <label for="brand_{{ $b->slug }}"
                                            class="flex items-center cursor-pointer text-gray-700 dark:text-gray-300">
                                            <input type="checkbox" wire:model.live="selectedBrands"
                                                value="{{ $b->id }}" id="brand_{{ $b->slug }}"
                                                class="w-4 h-4 mr-2 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                            <span class="text-lg">{{ $b->name }}</span>
                                        </label>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <!-- Product Status -->
                        <div
                            class="p-4 mb-5 bg-white border border-gray-200 rounded-lg dark:bg-gray-900 dark:border-gray-700">
                            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-300">Product Status</h2>
                            <div class="w-16 pb-2 mb-6 border-b border-rose-600 dark:border-gray-500"></div>
                            <ul>
                                <li class="mb-4">
                                    <label for="featured"
                                        class="flex items-center cursor-pointer text-gray-700 dark:text-gray-300">
                                        <input type="checkbox" id="featured" wire:model.live="featured" value="1"
                                            class="w-4 h-4 mr-2 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span class="text-lg">Featured Products</span>
                                    </label>
                                </li>
                                <li class="mb-4">
                                    <label for="on_sale"
                                        class="flex items-center cursor-pointer text-gray-700 dark:text-gray-300">
                                        <input type="checkbox" id="on_sale" wire:model.live="onSale" value="1"
                                            class="w-4 h-4 mr-2 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span class="text-lg">On Sale Products</span>
                                    </label>
                                </li>
                            </ul>
                        </div>

                        <!-- Filter Harga -->
                        <div
                            class="p-4 mb-5 bg-white border border-gray-200 rounded-lg dark:bg-gray-900 dark:border-gray-700">
                            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-300">Harga</h2>
                            <div class="w-16 pb-2 mb-6 border-b border-rose-600 dark:border-gray-500"></div>

                            <div class="space-y-3">
                                <!-- Input Harga Minimum -->
                                <div>
                                    <label for="min_price"
                                        class="block mb-1 text-xs font-medium text-gray-500 dark:text-gray-400">
                                        Harga Terendah
                                    </label>
                                    <div class="relative">
                                        <span
                                            class="absolute inset-y-0 left-0 flex items-center pl-3 text-sm font-semibold text-gray-500 dark:text-gray-400">
                                            Rp
                                        </span>
                                        <input id="min_price" type="text"
                                            x-mask:dynamic="$money($input, ',', '.', 0)" placeholder="0"
                                            wire:model.live.debounce.600ms="min_price"
                                            class="w-full py-2 pl-9 pr-3 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white">
                                    </div>
                                </div>

                                <!-- Input Harga Maksimum -->
                                <div>
                                    <label for="max_price"
                                        class="block mb-1 text-xs font-medium text-gray-500 dark:text-gray-400">
                                        Harga Tertinggi
                                    </label>
                                    <div class="relative">
                                        <span
                                            class="absolute inset-y-0 left-0 flex items-center pl-3 text-sm font-semibold text-gray-500 dark:text-gray-400">
                                            Rp
                                        </span>
                                        <input id="max_price" type="text"
                                            x-mask:dynamic="$money($input, ',', '.', 0)" placeholder="100.000.000"
                                            wire:model.live.debounce.600ms="max_price"
                                            class="w-full py-2 pl-9 pr-3 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Daftar Produk -->
                    <div class="w-full px-3 lg:w-3/4">
                        <!-- Sort Bar -->
                        <div class="mb-4">
                            <div
                                class="items-center justify-between hidden px-3 py-2 bg-gray-100 rounded-lg md:flex dark:bg-gray-900">
                                <div class="flex items-center">
                                    <label for="sort-products" class="sr-only">Sort products</label>
                                    <select id="sort-products" wire:model.live="sort"
                                        class="block w-44 text-base bg-gray-100 border-0 rounded cursor-pointer text-gray-700 dark:text-gray-300 dark:bg-gray-900 focus:ring-0">
                                        <option value="latest">Sort by latest</option>
                                        <option value="price">Sort by Price</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Grid Produk -->
                        <div class="flex flex-wrap -mx-3">
                            @forelse ($products as $p)
                                @php
                                    $images = is_array($p->images) ? $p->images : [];
                                    $firstImage = $images[0] ?? null;
                                @endphp
                                <div class="w-full px-3 mb-6 sm:w-1/2 md:w-1/3 flex"
                                    wire:key="product-{{ $p->id }}">
                                    <div
                                        class="flex flex-col justify-between w-full h-full bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition-shadow dark:bg-gray-900 dark:border-gray-700 overflow-hidden">
                                        <div>
                                            <!-- Gambar Produk -->
                                            <div class="relative bg-gray-100 dark:bg-gray-800 overflow-hidden">
                                                <a href="/products/{{ $p->slug }}" wire:navigate>
                                                    <img src="{{ $firstImage ? \Illuminate\Support\Facades\Storage::url($firstImage) : 'https://placehold.co/400x400?text=No+Image' }}"
                                                        alt="{{ $p->name }}"
                                                        class="object-cover w-full h-52 hover:scale-105 transition-transform duration-300">
                                                </a>
                                            </div>

                                            <!-- Judul & Harga -->
                                            <div class="p-3">
                                                <a href="/products/{{ $p->slug }}" wire:navigate
                                                    class="block text-sm font-medium text-gray-800 dark:text-gray-200 hover:text-blue-600 dark:hover:text-blue-400 line-clamp-2 h-10 leading-snug"
                                                    title="{{ $p->name }}">
                                                    {{ $p->name }}
                                                </a>

                                                <p class="mt-2 text-base font-bold text-green-600 dark:text-green-400">
                                                    {{ \Illuminate\Support\Number::currency((float) $p->price, 'IDR', 'id') }}
                                                </p>
                                            </div>
                                        </div>

                                        <!-- Tombol Add to Cart -->
                                        <div
                                            class="p-3 border-t border-gray-100 dark:border-gray-800 bg-gray-50 dark:bg-gray-800/50 mt-auto">
                                            <button type="button" wire:click="addToCart({{ $p->id }})"
                                                wire:loading.attr="disabled"
                                                wire:target="addToCart({{ $p->id }})"
                                                class="w-full py-2 px-3 text-sm font-medium text-center text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-md hover:bg-gray-100 dark:hover:bg-gray-600 flex items-center justify-center space-x-2 transition-colors cursor-pointer disabled:opacity-60">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    fill="currentColor" class="w-4 h-4 shrink-0" viewBox="0 0 16 16">
                                                    <path
                                                        d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .49.598l-1 5a.5.5 0 0 1-.465.401l-9.397.472L4.415 11H13a.5.5 0 0 1 0 1H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5zM3.102 4l.84 4.479 9.144-.459L13.89 4H3.102zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2z" />
                                                </svg>
                                                <span wire:loading.remove
                                                    wire:target="addToCart({{ $p->id }})">Add to Cart</span>
                                                <span wire:loading
                                                    wire:target="addToCart({{ $p->id }})">Adding...</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="w-full p-8 text-center text-gray-500 dark:text-gray-400">
                                    Tidak ada produk yang sesuai dengan filter.
                                </div>
                            @endforelse
                        </div>

                        <!-- Pagination -->
                        <div class="w-full flex justify-end mt-6">
                            {{ $products->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
