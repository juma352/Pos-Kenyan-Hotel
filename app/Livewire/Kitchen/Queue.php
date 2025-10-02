<?php

namespace App\Livewire\Kitchen;

use Livewire\Component;
use App\Models\Order;

class Queue extends Component
{
    public function render()
    {
        $pendingOrders = Order::with('items.meal')
            ->whereIn('status', ['pending', 'preparing'])
            ->latest()
            ->get();

        $readyOrders = Order::with('items.meal')
            ->where('status', 'ready')
            ->latest()
            ->get();

        return view('livewire.kitchen.queue', compact('pendingOrders', 'readyOrders'));
    }

    public function startPreparing($orderId)
    {
        $order = Order::findOrFail($orderId);
        $order->updateStatus('preparing');
        session()->flash('success', 'Order #' . $orderId . ' is now being prepared.');
    }

    public function markAsReady($orderId)
    {
        $order = Order::findOrFail($orderId);
        $order->updateStatus('ready');
        session()->flash('success', 'Order #' . $orderId . ' is ready for pickup.');
    }

    public function markAsCompleted($orderId)
    {
        $order = Order::findOrFail($orderId);
        $order->updateStatus('completed');
        session()->flash('success', 'Order #' . $orderId . ' has been completed.');
    }
}
