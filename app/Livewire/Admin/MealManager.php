<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Meal;
use App\Models\Category;

class MealManager extends Component
{
    public $name, $price, $category_id;
    public $meals = [];

    public function mount()
    {
        $this->loadMeals();
    }

    public function loadMeals()
    {
        $this->meals = Meal::with('category')->latest()->get();
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        Meal::create([
            'name' => $this->name,
            'price' => $this->price,
            'category_id' => $this->category_id,
        ]);

        $this->reset(['name', 'price', 'category_id']);
        $this->loadMeals();
        session()->flash('success', 'Meal added successfully.');
    }

    public function render()
    {
        return view('livewire.admin.meal-manager', [
            'categories' => Category::all(),
        ]);
    }
}
