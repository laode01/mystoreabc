<?php

namespace App\Livewire;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Order Details - LaOdeStore')]
class MyOrderDetailPage extends Component
{
    public Order $order;

    public function mount(Order $order): void
    {
        if ((int) $order->user_id !== (int) Auth::id()) {
            abort(403);
        }

        $this->order = $order->load(['items.product', 'address', 'user']);
    }

    public function render()
    {
        return view('livewire.my-order-detail-page', [
            'order' => $this->order,
        ]);
    }
}
