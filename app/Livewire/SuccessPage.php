<?php

namespace App\Livewire;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Success - LaOdeStore')]
class SuccessPage extends Component
{
    public function render()
    {
        $latest_order = Order::query()
            ->with(['address', 'items.product'])
            ->where('user_id', Auth::id())
            ->latest()
            ->first();

        return view('livewire.success-page', [
            'order' => $latest_order,
        ]);
    }
}
