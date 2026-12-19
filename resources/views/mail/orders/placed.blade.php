<x-mail::message>
    # Order Placed Successfully!

    Hi {{ $order->address?->first_name ?? ($order->user?->name ?? 'Customer') }},

    Thank you for your order at **{{ config('app.name') }}**. Your order has been received and is currently
    **{{ ucfirst((string) $order->status) }}**.

    <x-mail::panel>
        **Order Number:** #{{ $order->id }}
        **Order Date:** {{ $order->created_at?->format('d-m-Y') }}
        **Payment Method:**
        {{ match ($order->payment_method) {'cod' => 'Cash on Delivery','stripe' => 'Stripe','card' => 'Credit Card','bank' => 'Bank Transfer',default => strtoupper((string) $order->payment_method)} }}
        **Payment Status:** {{ ucfirst((string) $order->payment_status) }}
        @if ($order->shipping_method)
            **Shipping Method:** {{ strtoupper((string) $order->shipping_method) }}
        @endif
        **Grand Total:** {{ \Illuminate\Support\Number::currency((float) ($order->grand_total ?? 0), 'IDR') }}
    </x-mail::panel>

    <x-mail::button :url="$url">
        View Order
    </x-mail::button>

    Thanks,<br>
    {{ config('app.name') }}
</x-mail::message>
