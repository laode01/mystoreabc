<div>
    <div class="w-full max-w-[85rem] py-10 px-4 sm:px-6 lg:px-8 mx-auto">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white mb-4">
            Checkout
        </h1>

        <form wire:submit.prevent="placeOrder">
            <div class="grid grid-cols-12 gap-4">
                <div class="md:col-span-12 lg:col-span-8 col-span-12">
                    <!-- Card -->
                    <div class="bg-white rounded-xl shadow p-4 sm:p-7 dark:bg-slate-900">
                        <!-- Shipping Address -->
                        <div class="mb-6">
                            <h2 class="text-xl font-bold underline text-gray-700 dark:text-white mb-2">
                                Shipping Address
                            </h2>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-gray-700 dark:text-white mb-1" for="first_name">
                                        First Name
                                    </label>
                                    <input wire:model="first_name" id="first_name" type="text"
                                        @class([
                                            'w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none',
                                            'border-red-500 dark:border dark:border-red-500' => $errors->has(
                                                'first_name'),
                                            'border-gray-300' => !$errors->has('first_name'),
                                        ])>
                                    @error('first_name')
                                        <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-gray-700 dark:text-white mb-1" for="last_name">
                                        Last Name
                                    </label>
                                    <input wire:model="last_name" id="last_name" type="text"
                                        @class([
                                            'w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none',
                                            'border-red-500 dark:border dark:border-red-500' => $errors->has(
                                                'last_name'),
                                            'border-gray-300' => !$errors->has('last_name'),
                                        ])>
                                    @error('last_name')
                                        <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mt-4">
                                <label class="block text-gray-700 dark:text-white mb-1" for="phone">
                                    Phone
                                </label>
                                <input wire:model="phone" id="phone" type="text" @class([
                                    'w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none',
                                    'border-red-500 dark:border dark:border-red-500' => $errors->has('phone'),
                                    'border-gray-300' => !$errors->has('phone'),
                                ])>
                                @error('phone')
                                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mt-4">
                                <label class="block text-gray-700 dark:text-white mb-1" for="address">
                                    Address
                                </label>
                                <input wire:model="street_address" id="address" type="text"
                                    @class([
                                        'w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none',
                                        'border-red-500 dark:border dark:border-red-500' => $errors->has(
                                            'street_address'),
                                        'border-gray-300' => !$errors->has('street_address'),
                                    ])>
                                @error('street_address')
                                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mt-4">
                                <label class="block text-gray-700 dark:text-white mb-1" for="city">
                                    City
                                </label>
                                <input wire:model="city" id="city" type="text" @class([
                                    'w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none',
                                    'border-red-500 dark:border dark:border-red-500' => $errors->has('city'),
                                    'border-gray-300' => !$errors->has('city'),
                                ])>
                                @error('city')
                                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-4 mt-4">
                                <div>
                                    <label class="block text-gray-700 dark:text-white mb-1" for="state">
                                        State
                                    </label>
                                    <input wire:model="state" id="state" type="text"
                                        @class([
                                            'w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none',
                                            'border-red-500 dark:border dark:border-red-500' => $errors->has('state'),
                                            'border-gray-300' => !$errors->has('state'),
                                        ])>
                                    @error('state')
                                        <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-gray-700 dark:text-white mb-1" for="zip_code">
                                        ZIP Code
                                    </label>
                                    <input wire:model="zip_code" id="zip_code" type="text"
                                        @class([
                                            'w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none',
                                            'border-red-500 dark:border dark:border-red-500' => $errors->has(
                                                'zip_code'),
                                            'border-gray-300' => !$errors->has('zip_code'),
                                        ])>
                                    @error('zip_code')
                                        <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mt-4">
                                <label class="block text-gray-700 dark:text-white mb-1" for="shipping_method">
                                    Shipping Method (Optional)
                                </label>
                                <select wire:model="shipping_method" id="shipping_method" @class([
                                    'w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none',
                                    'border-red-500 dark:border dark:border-red-500' => $errors->has(
                                        'shipping_method'),
                                    'border-gray-300' => !$errors->has('shipping_method'),
                                ])>
                                    <option value="">-- Select Courier --</option>
                                    <option value="jne">JNE</option>
                                    <option value="tiki">TIKI</option>
                                    <option value="pos">POS</option>
                                    <option value="sicepat">Sicepat</option>
                                    <option value="j&e">J&E</option>
                                </select>
                                @error('shipping_method')
                                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="text-lg font-semibold mb-4">
                            Select Payment Method
                        </div>

                        <ul class="grid w-full gap-6 md:grid-cols-2">
                            <li>
                                <input wire:model="payment_method" class="hidden peer" id="cod"
                                    name="payment_method" type="radio" value="cod">
                                <label
                                    class="inline-flex items-center justify-between w-full p-5 text-gray-500 bg-white border border-gray-200 rounded-lg cursor-pointer dark:hover:text-gray-300 dark:border-gray-700 dark:peer-checked:text-blue-500 peer-checked:border-blue-600 peer-checked:text-blue-600 hover:text-gray-600 hover:bg-gray-100 dark:text-gray-400 dark:bg-gray-800 dark:hover:bg-gray-700"
                                    for="cod">
                                    <span class="w-full text-lg font-semibold">
                                        Cash on Delivery
                                    </span>
                                    <svg aria-hidden="true" class="w-5 h-5 ms-3 rtl:rotate-180" fill="none"
                                        viewbox="0 0 14 10" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1 5h12m0 0L9 1m4 4L9 9" stroke="currentColor" stroke-linecap="round"
                                            stroke-linejoin="round" stroke-width="2" />
                                    </svg>
                                </label>
                            </li>

                            <li>
                                <input wire:model="payment_method" class="hidden peer" id="stripe"
                                    name="payment_method" type="radio" value="stripe">
                                <label
                                    class="inline-flex items-center justify-between w-full p-5 text-gray-500 bg-white border border-gray-200 rounded-lg cursor-pointer dark:hover:text-gray-300 dark:border-gray-700 dark:peer-checked:text-blue-500 peer-checked:border-blue-600 peer-checked:text-blue-600 hover:text-gray-600 hover:bg-gray-100 dark:text-gray-400 dark:bg-gray-800 dark:hover:bg-gray-700"
                                    for="stripe">
                                    <span class="w-full text-lg font-semibold">
                                        Stripe
                                    </span>
                                    <svg aria-hidden="true" class="w-5 h-5 ms-3 rtl:rotate-180" fill="none"
                                        viewbox="0 0 14 10" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1 5h12m0 0L9 1m4 4L9 9" stroke="currentColor" stroke-linecap="round"
                                            stroke-linejoin="round" stroke-width="2" />
                                    </svg>
                                </label>
                            </li>
                        </ul>

                        @error('payment_method')
                            <div class="text-red-500 text-sm mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <!-- End Card -->
                </div>

                <div class="md:col-span-12 lg:col-span-4 col-span-12">
                    <div class="bg-white rounded-xl shadow p-4 sm:p-7 dark:bg-slate-900">
                        <div class="text-xl font-bold underline text-gray-700 dark:text-white mb-2">
                            ORDER SUMMARY
                        </div>

                        <div class="flex justify-between mb-2 font-bold">
                            <span>Subtotal</span>
                            <span>{{ Number::currency($grand_total, 'IDR') }}</span>
                        </div>

                        <div class="flex justify-between mb-2 font-bold">
                            <span>Taxes</span>
                            <span>{{ Number::currency(0, 'IDR') }}</span>
                        </div>

                        <div class="flex justify-between mb-2 font-bold">
                            <span>Shipping Cost</span>
                            <span>{{ Number::currency(0, 'IDR') }}</span>
                        </div>

                        <hr class="bg-slate-400 my-4 h-1 rounded border-0">

                        <div class="flex justify-between mb-2 font-bold">
                            <span>Grand Total</span>
                            <span>{{ Number::currency($grand_total, 'IDR') }}</span>
                        </div>
                    </div>

                    <button type="submit" wire:loading.attr="disabled"
                        class="bg-green-500 mt-4 w-full p-3 rounded-lg text-lg text-white hover:bg-green-600 disabled:opacity-50 cursor-pointer">
                        <span wire:loading.remove wire:target="placeOrder">Place Order</span>
                        <span wire:loading wire:target="placeOrder">Processing...</span>
                    </button>

                    <div class="bg-white mt-4 rounded-xl shadow p-4 sm:p-7 dark:bg-slate-900">
                        <div class="text-xl font-bold underline text-gray-700 dark:text-white mb-2">
                            BASKET SUMMARY
                        </div>

                        <ul class="divide-y divide-gray-200 dark:divide-gray-700" role="list">
                            @foreach ($cart_items as $item)
                                <li class="py-3 sm:py-4">
                                    <div class="flex items-center">
                                        <div class="shrink-0">
                                            <img alt="{{ $item['name'] }}"
                                                class="w-12 h-12 rounded-full object-cover"
                                                src="{{ url('storage', $item['image']) }}">
                                        </div>
                                        <div class="flex-1 min-w-0 ms-4">
                                            <p class="text-sm font-medium text-gray-900 truncate dark:text-white">
                                                {{ $item['name'] }}
                                            </p>
                                            <p class="text-sm text-gray-500 truncate dark:text-gray-400">
                                                Quantity: {{ $item['quantity'] }}
                                            </p>
                                        </div>
                                        <div
                                            class="inline-flex items-center text-base font-semibold text-gray-900 dark:text-white">
                                            {{ Number::currency($item['total_amount'], 'IDR') }}
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
