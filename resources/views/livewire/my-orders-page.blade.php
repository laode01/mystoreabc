<div>
    <div class="w-full max-w-[85rem] py-10 px-4 sm:px-6 lg:px-8 mx-auto">
        <h1 class="text-4xl font-bold text-slate-500 dark:text-slate-200">My Orders</h1>

        <div class="flex flex-col bg-white dark:bg-slate-900 p-5 rounded-xl mt-4 shadow-lg">
            <div class="-m-1.5 overflow-x-auto">
                <div class="p-1.5 min-w-full inline-block align-middle">
                    <div class="overflow-hidden">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead>
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-3 text-start text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">
                                        Order
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 text-start text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">
                                        Date
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 text-start text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">
                                        Order Status
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 text-start text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">
                                        Payment Status
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 text-start text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">
                                        Order Amount
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 text-end text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">
                                        Action
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($orders as $order)
                                    @php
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
                                    @endphp

                                    <tr wire:key="order-{{ $order->id }}"
                                        class="odd:bg-white even:bg-gray-100 dark:odd:bg-slate-900 dark:even:bg-slate-800">
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800 dark:text-gray-200">
                                            {{ $order->id }}
                                        </td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-gray-200">
                                            {{ $order->created_at?->format('d-m-Y') }}
                                        </td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-gray-200">
                                            <span class="{{ $orderStatusBadge }} py-1 px-3 rounded shadow inline-block">
                                                {{ ucfirst((string) $order->status) }}
                                            </span>
                                        </td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-gray-200">
                                            <span
                                                class="{{ $paymentStatusBadge }} py-1 px-3 rounded shadow inline-block">
                                                {{ ucfirst((string) $order->payment_status) }}
                                            </span>
                                        </td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-gray-200">
                                            {{ Number::currency((float) ($order->grand_total ?? 0), 'IDR') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-end text-sm font-medium">
                                            <a href="{{ route('my-orders.detail', ['order' => $order->id]) }}"
                                                wire:navigate
                                                class="bg-slate-600 text-white py-2 px-4 rounded-md hover:bg-slate-500">
                                                View Details
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6"
                                            class="px-6 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                            You have no orders yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($orders->hasPages())
                        <div class="mt-4">
                            {{ $orders->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
