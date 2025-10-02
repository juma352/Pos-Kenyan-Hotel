<?php

namespace App\Livewire\Cashier;

use Livewire\Component;
use App\Models\Meal;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Collection;

class OrderScreen extends Component
{
    public $cart = [];
    public $table_number;
    public $search = '';

    public function addToCart($mealId)
    {
        $meal = Meal::findOrFail($mealId);
        $this->cart[$mealId] = [
            'name' => $meal->name,
            'price' => $meal->price,
            'quantity' => ($this->cart[$mealId]['quantity'] ?? 0) + 1,
        ];
    }

    public function removeFromCart($mealId)
    {
        unset($this->cart[$mealId]);
    }

    public function getTotalProperty()
    {
        return collect($this->cart)->sum(fn($item) => $item['price'] * $item['quantity']);
    }

    public function checkout()
    {
        $order = Order::create([
            'table_number' => $this->table_number,
            'total' => $this->total,
            'status' => 'pending',
        ]);

        foreach ($this->cart as $mealId => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'meal_id' => $mealId,
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);
        }

        $this->reset(['cart', 'table_number']);
        session()->flash('success', 'Order placed successfully.');
    }

    public function render()
    {
        $meals = Meal::where('name', 'like', "%{$this->search}%")->get();
        return view('livewire.cashier.order-screen', compact('meals'));
    }
}

