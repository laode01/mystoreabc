<div>
    <!-- Hero Section -->
    <div
        class="w-full min-h-[calc(100vh-4rem)] flex items-center bg-gradient-to-r from-blue-200 to-cyan-200 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-[85rem] w-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-8 xl:gap-20 md:items-center">
                <div>
                    <h1
                        class="block text-3xl font-bold text-gray-800 sm:text-4xl lg:text-6xl lg:leading-tight dark:text-white">
                        Start your journey with <span class="text-blue-600">LaOdeStore</span>
                    </h1>
                    <p class="mt-3 text-lg text-gray-800 dark:text-gray-300">
                        Purchase wide varieties of electronics products like Smartphones, Laptops, Smartwatches,
                        Television and many more.
                    </p>

                    <!-- Buttons -->
                    <div class="mt-7 grid gap-3 w-full sm:inline-flex">
                        <a href="{{ route('products') }}" wire:navigate
                            class="py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500">
                            Browse products
                            <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
                        </a>
                        <a href="{{ route('categories') }}" wire:navigate
                            class="py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-sm hover:bg-gray-50 transition dark:bg-slate-900 dark:border-gray-700 dark:text-white dark:hover:bg-gray-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500">
                            Explore categories
                        </a>
                    </div>

                    <!-- Review Summary -->
                    <div class="mt-6 lg:mt-10 grid grid-cols-2 gap-x-5">
                        <div class="py-5">
                            <div class="flex space-x-1 text-amber-500">
                                @for ($i = 0; $i < 5; $i++)
                                    <svg class="size-4 fill-current" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 24 24">
                                        <path
                                            d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01L12 2z" />
                                    </svg>
                                @endfor
                            </div>
                            <p class="mt-3 text-sm text-gray-800 dark:text-gray-200">
                                <span class="font-bold">4.6</span> /5 - from 12k reviews
                            </p>
                        </div>

                        <div class="py-5">
                            <div class="flex space-x-1 text-amber-500">
                                @for ($i = 0; $i < 4; $i++)
                                    <svg class="size-4 fill-current" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 24 24">
                                        <path
                                            d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01L12 2z" />
                                    </svg>
                                @endfor
                                <svg class="size-4 text-amber-500/40 fill-current" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24">
                                    <path
                                        d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01L12 2z" />
                                </svg>
                            </div>
                            <p class="mt-3 text-sm text-gray-800 dark:text-gray-200">
                                <span class="font-bold">4.8</span> /5 - from 5k reviews
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Hero Image -->
                <div class="relative">
                    <img class="w-full rounded-xl object-cover"
                        src="https://static.vecteezy.com/system/resources/previews/011/993/278/non_2x/3d-render-online-shopping-bag-using-credit-card-or-cash-for-future-use-credit-card-money-financial-security-on-mobile-3d-application-3d-shop-purchase-basket-retail-store-on-e-commerce-free-png.png"
                        alt="LaOdeStore online electronics shopping illustration">
                </div>
            </div>
        </div>
    </div>

    <!-- Brand Section Start -->
    <section class="py-20">
        <div class="max-w-xl mx-auto px-4">
            <div class="text-center">
                <div class="relative flex flex-col items-center">
                    <h2 class="text-4xl sm:text-5xl font-bold text-gray-900 dark:text-gray-200">
                        Browse Popular <span class="text-blue-500">Brands</span>
                    </h2>
                    <div class="flex w-40 mt-3 mb-6 overflow-hidden rounded">
                        <div class="flex-1 h-2 bg-blue-200"></div>
                        <div class="flex-1 h-2 bg-blue-400"></div>
                        <div class="flex-1 h-2 bg-blue-600"></div>
                    </div>
                </div>
                <p class="mb-12 text-base text-center text-gray-500 dark:text-gray-400">
                    Explore trusted electronics brands available at LaOdeStore with quality and reliability.
                </p>
            </div>
        </div>

        <div class="max-w-6xl px-4 py-4 mx-auto lg:py-0">
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($brands as $brand)
                    @php
                        $brandUrl = route('products', ['selectedBrands' => [$brand->id]]);
                    @endphp
                    <div class="bg-white border border-gray-100 rounded-lg shadow-md hover:shadow-lg transition dark:bg-gray-800 dark:border-gray-700 overflow-hidden"
                        wire:key="brand-{{ $brand->id }}">
                        <a href="{{ $brandUrl }}" wire:navigate class="block overflow-hidden">
                            @if ($brand->image)
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($brand->image) }}"
                                    alt="{{ $brand->name }}"
                                    class="object-cover w-full h-56 hover:scale-105 transition-transform duration-300">
                            @endif
                        </a>
                        <div class="p-5 text-center">
                            <a href="{{ $brandUrl }}" wire:navigate
                                class="text-xl font-bold tracking-tight text-gray-900 hover:text-blue-600 dark:text-gray-200 dark:hover:text-blue-400">
                                {{ $brand->name }}
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- Brand Section End -->

    <!-- Category Section Start -->
    <section class="bg-orange-100/80 dark:bg-slate-900/60 py-20">
        <div class="max-w-xl mx-auto px-4">
            <div class="text-center">
                <div class="relative flex flex-col items-center">
                    <h2 class="text-4xl sm:text-5xl font-bold text-gray-900 dark:text-gray-200">
                        Browse <span class="text-blue-500">Categories</span>
                    </h2>
                    <div class="flex w-40 mt-3 mb-6 overflow-hidden rounded">
                        <div class="flex-1 h-2 bg-blue-200"></div>
                        <div class="flex-1 h-2 bg-blue-400"></div>
                        <div class="flex-1 h-2 bg-blue-600"></div>
                    </div>
                </div>
                <p class="mb-12 text-base text-center text-gray-500 dark:text-gray-400">
                    Find product categories tailored to your daily work, entertainment, and lifestyle needs.
                </p>
            </div>
        </div>

        <div class="max-w-[85rem] px-4 sm:px-6 lg:px-8 mx-auto">
            <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-6">
                @foreach ($categories as $category)
                    <a href="{{ route('products', ['selectedCategories' => [$category->id]]) }}" wire:navigate
                        wire:key="category-{{ $category->id }}"
                        class="group flex flex-col bg-white border border-gray-200 shadow-sm rounded-xl hover:shadow-md transition dark:bg-slate-900 dark:border-gray-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500">
                        <div class="p-4 md:p-5">
                            <div class="flex justify-between items-center">
                                <div class="flex items-center min-w-0">
                                    @if ($category->image)
                                        <img class="size-10 rounded-full object-cover shrink-0"
                                            src="{{ \Illuminate\Support\Facades\Storage::url($category->image) }}"
                                            alt="{{ $category->name }}">
                                    @endif
                                    <div class="ms-3 min-w-0">
                                        <h3
                                            class="group-hover:text-blue-600 font-semibold text-gray-800 truncate dark:group-hover:text-blue-400 dark:text-gray-200">
                                            {{ $category->name }}
                                        </h3>
                                    </div>
                                </div>
                                <div class="ps-3 shrink-0 text-gray-500 group-hover:text-blue-600 dark:text-gray-400">
                                    <svg class="size-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m9 18 6-6-6-6" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    <!-- Category Section End -->

    <!-- Customer Review Section Start -->
    <section class="py-14 font-poppins dark:bg-gray-800">
        <div class="max-w-6xl px-4 py-6 mx-auto lg:py-4 md:px-6">
            <div class="max-w-xl mx-auto">
                <div class="text-center">
                    <div class="relative flex flex-col items-center">
                        <h2 class="text-4xl sm:text-5xl font-bold text-gray-900 dark:text-gray-200">
                            Customer <span class="text-blue-500">Reviews</span>
                        </h2>
                        <div class="flex w-40 mt-3 mb-6 overflow-hidden rounded">
                            <div class="flex-1 h-2 bg-blue-200"></div>
                            <div class="flex-1 h-2 bg-blue-400"></div>
                            <div class="flex-1 h-2 bg-blue-600"></div>
                        </div>
                    </div>
                    <p class="mb-12 text-base text-center text-gray-500 dark:text-gray-400">
                        Feedback from shoppers who order electronics and track deliveries at LaOdeStore.
                    </p>
                </div>
            </div>

            @php
                $reviews = [
                    [
                        'name' => 'Adren Roy',
                        'role' => 'Web Designer',
                        'joined' => 'Joined 12, SEP, 2022',
                        'avatar' => 'https://i.postimg.cc/rF6G0Dh9/pexels-emmy-e-2381069.jpg',
                        'quote' =>
                            'Pengalaman belanja cukup mudah dan detail pesanan tampil jelas sejak checkout hingga pengiriman.',
                        'rating' => '4.5',
                        'likes' => 12,
                    ],
                    [
                        'name' => 'Sonira Roy',
                        'role' => 'Manager',
                        'joined' => 'Joined 12, SEP, 2022',
                        'avatar' => 'https://i.postimg.cc/q7pv50zT/pexels-edmond-dant-s-4342352.jpg',
                        'quote' => 'Filter kategori dan brand membantu menemukan perangkat yang sesuai dengan cepat.',
                        'rating' => '4.8',
                        'likes' => 18,
                    ],
                    [
                        'name' => 'William Harry',
                        'role' => 'Marketing Officer',
                        'joined' => 'Joined 12, SEP, 2022',
                        'avatar' => 'https://i.postimg.cc/JzmrHQmk/pexels-pixabay-220453.jpg',
                        'quote' => 'Proses pemesanan rapi dan notifikasi pesanan memudahkan pengecekan transaksi.',
                        'rating' => '4.7',
                        'likes' => 9,
                    ],
                    [
                        'name' => 'James Jack',
                        'role' => 'Java Programmer',
                        'joined' => 'Joined 12, SEP, 2022',
                        'avatar' => 'https://i.postimg.cc/4NMZPYdh/pexels-dinielle-de-veyra-4195342.jpg',
                        'quote' => 'Katalog produknya terstruktur dan perpindahan antar halaman terasa ringan.',
                        'rating' => '4.9',
                        'likes' => 15,
                    ],
                ];
            @endphp

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                @foreach ($reviews as $review)
                    <div class="py-6 bg-white rounded-md shadow dark:bg-gray-900">
                        <div
                            class="flex flex-wrap items-center justify-between pb-4 mb-6 space-x-2 border-b dark:border-gray-700">
                            <div class="flex items-center px-6 mb-2 md:mb-0">
                                <div class="flex mr-3 shrink-0">
                                    <img src="{{ $review['avatar'] }}" alt="{{ $review['name'] }}"
                                        class="object-cover w-12 h-12 rounded-full">
                                </div>
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-300">
                                        {{ $review['name'] }}
                                    </h3>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ $review['role'] }}
                                    </p>
                                </div>
                            </div>
                            <p class="px-6 text-sm font-medium text-gray-600 dark:text-gray-400">
                                {{ $review['joined'] }}
                            </p>
                        </div>

                        <p class="px-6 mb-6 text-base text-gray-600 dark:text-gray-300">
                            {{ $review['quote'] }}
                        </p>

                        <div class="flex flex-wrap items-center justify-between pt-4 border-t dark:border-gray-700">
                            <div class="flex items-center px-6 mb-2 md:mb-0">
                                <ul class="flex items-center justify-start mr-3 text-blue-500 dark:text-blue-400">
                                    @for ($i = 0; $i < 4; $i++)
                                        <li>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                fill="currentColor" class="w-4 h-4 mr-1" viewBox="0 0 16 16">
                                                <path
                                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                                            </svg>
                                        </li>
                                    @endfor
                                </ul>
                                <span class="text-sm text-gray-500 dark:text-gray-400">
                                    Rating: <strong
                                        class="font-semibold text-gray-700 dark:text-gray-300">{{ $review['rating'] }}</strong>
                                </span>
                            </div>

                            <div
                                class="flex items-center px-6 space-x-4 text-sm font-medium text-gray-500 dark:text-gray-400">
                                <span class="inline-flex items-center text-gray-700 dark:text-gray-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        fill="currentColor" class="w-4 h-4 mr-1 text-blue-400" viewBox="0 0 16 16">
                                        <path
                                            d="M6.956 1.745C7.021.81 7.908.087 8.864.325l.261.066c.463.116.874.456 1.012.965.22.816.533 2.511.062 4.51a9.84 9.84 0 0 1 .443-.051c.713-.065 1.669-.072 2.516.21.518.173.994.681 1.2 1.273.184.532.16 1.162-.234 1.733.058.119.103.242.138.363.077.27.113.567.113.856 0 .289-.036.586-.113.856-.039.135-.09.273-.16.404.169.387.107.819-.003 1.148a3.163 3.163 0 0 1-.488.901c.054.152.076.312.076.465 0 .305-.089.625-.253.912C13.1 15.522 12.437 16 11.5 16H8c-.605 0-1.07-.081-1.466-.218a4.82 4.82 0 0 1-.97-.484l-.048-.03c-.504-.307-.999-.609-2.068-.722C2.682 14.464 2 13.846 2 13V9c0-.85.685-1.432 1.357-1.615.849-.232 1.574-.787 2.132-1.41.56-.627.914-1.28 1.039-1.639.199-.575.356-1.539.428-2.59z" />
                                    </svg>
                                    {{ $review['likes'] }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- Customer Review Section End -->
</div>
