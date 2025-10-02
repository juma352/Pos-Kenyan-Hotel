<?php

namespace App\Livewire\Kitchen;

use Livewire\Component;
use App\Models\Order;

class Queue extends Component
{
    public function render()
    {
        $orders = Order::with('items.meal')->where('status', 'pending')->latest()->get();
        return view('livewire.kitchen.queue', compact('orders'));
    }

    public function markAsReady($orderId)
    {
        $order = Order::findOrFail($orderId);
        $order->status = 'served';
        $order->save();
    }
}
