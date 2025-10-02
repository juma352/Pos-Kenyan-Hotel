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
    public $selectedCategory = '';
    public $notes = '';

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
        $this->validate([
            'table_number' => 'required|string',
            'cart' => 'required|array|min:1',
        ]);

        $order = Order::create([
            'table_number' => $this->table_number,
            'user_id' => auth()->id(),
            'total' => $this->total,
            'status' => 'pending',
            'notes' => $this->notes,
        ]);

        foreach ($this->cart as $mealId => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'meal_id' => $mealId,
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);

            $meal = Meal::find($mealId);
            if ($meal) {
                $meal->decrementStock($item['quantity']);
            }
        }

        $this->reset(['cart', 'table_number', 'notes']);
        session()->flash('success', 'Order #' . $order->id . ' placed successfully.');
    }

    public function updateQuantity($mealId, $quantity)
    {
        if ($quantity <= 0) {
            unset($this->cart[$mealId]);
        } else {
            $this->cart[$mealId]['quantity'] = $quantity;
        }
    }

    public function render()
    {
        $query = Meal::with('category')
            ->where('is_available', true)
            ->where('stock', '>', 0);

        if ($this->search) {
            $query->where('name', 'like', "%{$this->search}%");
        }

        if ($this->selectedCategory) {
            $query->where('category_id', $this->selectedCategory);
        }

        $meals = $query->get();
        $categories = \App\Models\Category::all();

        return view('livewire.cashier.order-screen', compact('meals', 'categories'));
    }
}

