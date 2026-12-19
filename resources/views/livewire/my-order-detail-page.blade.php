<div>
    @php
        $shippingAmount = (float) ($order->shipping_amount ?? 0);
        $grandTotal = (float) ($order->grand_total ?? 0);
        $subtotal = max(0, $grandTotal - $shippingAmount);

        $orderStatusBadge = match ($order->status) {
            'pending' => 'bg-amber-500 text-white',
            'processing' => 'bg-sky-500 text-white',
            'shipped', 'delivered' => 'bg-green-500 text-white',
            'cancelled' => 'bg-red-500 text-white',
            default => 'bg-gray-500 text-white',
        };

        $paymentStatusBadge = match ($order->payment_status) {
            'paid' => 'bg-green-500 text-white',
            'pending' => 'bg-amber-500 text-white',
            'unpaid', 'cancelled' => 'bg-red-500 text-white',
            default => 'bg-gray-500 text-white',
        };

        $customerName =
            trim(($order->address?->first_name ?? '') . ' ' . ($order->address?->last_name ?? '')) ?:
            $order->user?->name ?? (Auth::user()?->name ?? 'Customer');
    @endphp

    <div class="w-full max-w-[85rem] py-10 px-4 sm:px-6 lg:px-8 mx-auto">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-4xl font-bold text-slate-500 dark:text-slate-200">
                Order Details #{{ $order->id }}
            </h1>
            <a href="{{ route('my-orders') }}" wire:navigate
                class="text-sm font-medium text-blue-600 hover:underline dark:text-blue-400">
                &larr; Back to My Orders
            </a>
        </div>

        <!-- Grid -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mt-5">
            <!-- Card: Customer -->
            <div class="flex flex-col bg-white border shadow-sm rounded-xl dark:bg-slate-900 dark:border-gray-800">
                <div class="p-4 md:p-5 flex gap-x-4">
                    <div
                        class="shrink-0 flex justify-center items-center size-[46px] bg-gray-100 rounded-lg dark:bg-gray-800">
                        <svg class="shrink-0 size-5 text-gray-600 dark:text-gray-400" xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                        </svg>
                    </div>

                    <div class="grow">
                        <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">
                            Customer
                        </p>
                        <div class="mt-1 text-base font-medium text-gray-800 dark:text-gray-200">
                            {{ $customerName }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card: Order Date -->
            <div class="flex flex-col bg-white border shadow-sm rounded-xl dark:bg-slate-900 dark:border-gray-800">
                <div class="p-4 md:p-5 flex gap-x-4">
                    <div
                        class="shrink-0 flex justify-center items-center size-[46px] bg-gray-100 rounded-lg dark:bg-gray-800">
                        <svg class="shrink-0 size-5 text-gray-600 dark:text-gray-400" xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 22h14" />
                            <path d="M5 2h14" />
                            <path d="M17 22v-4.172a2 2 0 0 0-.586-1.414L12 12l-4.414 4.414A2 2 0 0 0 7 17.828V22" />
                            <path d="M7 2v4.172a2 2 0 0 0 .586 1.414L12 12l4.414-4.414A2 2 0 0 0 17 6.172V2" />
                        </svg>
                    </div>

                    <div class="grow">
                        <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">
                            Order Date
                        </p>
                        <div class="mt-1">
                            <h3 class="text-xl font-medium text-gray-800 dark:text-gray-200">
                                {{ $order->created_at?->format('d-m-Y') }}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card: Order Status -->
            <div class="flex flex-col bg-white border shadow-sm rounded-xl dark:bg-slate-900 dark:border-gray-800">
                <div class="p-4 md:p-5 flex gap-x-4">
                    <div
                        class="shrink-0 flex justify-center items-center size-[46px] bg-gray-100 rounded-lg dark:bg-gray-800">
                        <svg class="shrink-0 size-5 text-gray-600 dark:text-gray-400" xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 11V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h6" />
                            <path d="m12 12 4 10 1.7-4.3L22 16Z" />
                        </svg>
                    </div>

                    <div class="grow">
                        <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">
                            Order Status
                        </p>
                        <div class="mt-1">
                            <span class="{{ $orderStatusBadge }} py-1 px-3 rounded shadow inline-block">
                                {{ ucfirst((string) $order->status) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card: Payment Status -->
            <div class="flex flex-col bg-white border shadow-sm rounded-xl dark:bg-slate-900 dark:border-gray-800">
                <div class="p-4 md:p-5 flex gap-x-4">
                    <div
                        class="shrink-0 flex justify-center items-center size-[46px] bg-gray-100 rounded-lg dark:bg-gray-800">
                        <svg class="shrink-0 size-5 text-gray-600 dark:text-gray-400" xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12s2.545-5 7-5c4.454 0 7 5 7 5s-2.546 5-7 5c-4.455 0-7-5-7-5z" />
                            <path d="M12 13a1 1 0 1 0 0-2 1 1 0 0 0 0 2z" />
                            <path d="M21 17v2a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-2" />
                            <path d="M21 7V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v2" />
                        </svg>
                    </div>

                    <div class="grow">
                        <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">
                            Payment Status
                        </p>
                        <div class="mt-1">
                            <span class="{{ $paymentStatusBadge }} py-1 px-3 rounded shadow inline-block">
                                {{ ucfirst((string) $order->payment_status) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Grid -->

        <div class="flex flex-col md:flex-row gap-4 mt-4">
            <div class="md:w-3/4">
                <!-- Order Items -->
                <div class="bg-white dark:bg-slate-900 overflow-x-auto rounded-lg shadow-md p-6 mb-4">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b dark:border-gray-700">
                                <th class="text-left font-semibold pb-3 text-gray-700 dark:text-gray-300">Product</th>
                                <th class="text-left font-semibold pb-3 text-gray-700 dark:text-gray-300">Price</th>
                                <th class="text-left font-semibold pb-3 text-gray-700 dark:text-gray-300">Quantity</th>
                                <th class="text-left font-semibold pb-3 text-gray-700 dark:text-gray-300">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y dark:divide-gray-800">
                            @foreach ($order->items as $item)
                                @php
                                    $images = is_array($item->product?->images) ? $item->product->images : [];
                                    $imagePath = $images[0] ?? null;
                                @endphp
                                <tr wire:key="order-item-{{ $item->id }}">
                                    <td class="py-4 text-gray-800 dark:text-gray-200">
                                        <div class="flex items-center">
                                            @if ($imagePath)
                                                <img class="h-16 w-16 mr-4 rounded object-cover shrink-0"
                                                    src="{{ url('storage', $imagePath) }}"
                                                    alt="{{ $item->product?->name ?? 'Product image' }}">
                                            @endif
                                            <span class="font-semibold">
                                                {{ $item->product?->name ?? 'Product #' . $item->product_id }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="py-4 text-gray-800 dark:text-gray-200">
                                        {{ Number::currency((float) ($item->unit_amount ?? 0), 'IDR') }}
                                    </td>
                                    <td class="py-4 text-gray-800 dark:text-gray-200">
                                        <span class="text-center w-8">{{ $item->quantity }}</span>
                                    </td>
                                    <td class="py-4 text-gray-800 dark:text-gray-200">
                                        {{ Number::currency((float) ($item->total_amount ?? 0), 'IDR') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Shipping Address -->
                <div class="bg-white dark:bg-slate-900 overflow-x-auto rounded-lg shadow-md p-6 mb-4">
                    <h2 class="text-xl font-bold text-slate-600 dark:text-slate-300 mb-3">
                        Shipping Address
                    </h2>
                    <div class="flex flex-wrap justify-between items-start gap-4 text-gray-700 dark:text-gray-300">
                        <div>
                            <p class="font-medium">{{ $customerName }}</p>
                            <p>
                                {{ collect([
                                    $order->address?->street_address,
                                    $order->address?->city,
                                    $order->address?->state,
                                    $order->address?->zip_code,
                                ])->filter()->implode(', ') }}
                            </p>
                            @if ($order->shipping_method)
                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                    Courier: {{ strtoupper((string) $order->shipping_method) }}
                                </p>
                            @endif
                        </div>
                        <div>
                            <p class="font-semibold">Phone:</p>
                            <p>{{ $order->address?->phone ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Summary -->
            <div class="md:w-1/4">
                <div class="bg-white dark:bg-slate-900 rounded-lg shadow-md p-6 text-gray-800 dark:text-gray-200">
                    <h2 class="text-lg font-semibold mb-4">Summary</h2>
                    <div class="flex justify-between mb-2">
                        <span>Subtotal</span>
                        <span>{{ Number::currency($subtotal, 'IDR') }}</span>
                    </div>
                    <div class="flex justify-between mb-2">
                        <span>Taxes</span>
                        <span>{{ Number::currency(0, 'IDR') }}</span>
                    </div>
                    <div class="flex justify-between mb-2">
                        <span>Shipping</span>
                        <span>{{ Number::currency($shippingAmount, 'IDR') }}</span>
                    </div>
                    <hr class="my-2 border-gray-200 dark:border-gray-700">
                    <div class="flex justify-between mb-2">
                        <span class="font-semibold">Grand Total</span>
                        <span class="font-semibold">{{ Number::currency($grandTotal, 'IDR') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
