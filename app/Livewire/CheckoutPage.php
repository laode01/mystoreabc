<?php

namespace App\Livewire;

use App\Helpers\CartManagement;
use App\Mail\OrderPlaced;
use App\Models\Address;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Checkout - LaOdeStore')]
class CheckoutPage extends Component
{
    public $first_name;
    public $last_name;
    public $phone;
    public $street_address;
    public $city;
    public $state;
    public $zip_code;
    public $payment_method;
    public $shipping_method;

    public function mount()
    {
        $cart_items = CartManagement::getCartItemsFromCookie();
        if (count($cart_items) === 0) {
            return redirect()->route('products');
        }
    }

    public function placeOrder()
    {
        $this->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'street_address' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'zip_code' => 'required|string|max:255',
            'payment_method' => 'required|string|in:cod,stripe',
            'shipping_method' => 'nullable|string|in:jne,tiki,pos,sicepat,j&e',
        ]);

        $cart_items = CartManagement::getCartItemsFromCookie();
        if (count($cart_items) === 0) {
            return redirect()->route('products');
        }

        $shipping_amount = 0;
        $subtotal = CartManagement::calculateGrandTotal($cart_items);
        $grand_total = $subtotal + $shipping_amount;

        $order = DB::transaction(function () use ($cart_items, $grand_total, $shipping_amount) {
            $order = Order::create([
                'user_id' => Auth::id(),
                'grand_total' => $grand_total,
                'payment_method' => $this->payment_method,
                'payment_status' => 'pending',
                'status' => 'pending',
                'currency' => 'idr',
                'shipping_amount' => $shipping_amount,
                'shipping_method' => $this->shipping_method,
                'notes' => 'Order placed by ' . (Auth::user()?->name ?? 'Customer'),
            ]);

            Address::create([
                'order_id' => $order->id,
                'first_name' => $this->first_name,
                'last_name' => $this->last_name,
                'phone' => $this->phone,
                'street_address' => $this->street_address,
                'city' => $this->city,
                'state' => $this->state,
                'zip_code' => $this->zip_code,
            ]);

            $orderItems = collect($cart_items)->map(fn($item) => [
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'unit_amount' => $item['unit_amount'],
                'total_amount' => $item['total_amount'],
            ])->all();

            $order->items()->createMany($orderItems);

            return $order;
        });

        CartManagement::clearCartItems();
        Mail::to(Auth::user()->email)->send(new OrderPlaced($order));
        if ($this->payment_method === 'cod') {
            return redirect()->route('success');
        }

        return redirect()->route('my-orders');
    }

    public function render()
    {
        $cart_items = CartManagement::getCartItemsFromCookie();
        $grand_total = CartManagement::calculateGrandTotal($cart_items);

        return view('livewire.checkout-page', [
            'cart_items' => $cart_items,
            'grand_total' => $grand_total,
        ]);
    }
}
