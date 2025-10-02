<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Meal;
use App\Models\Category;

class MealManager extends Component
{
    public $name, $price, $category_id, $description, $stock, $image, $is_available = true;
    public $meals = [];
    public $editingMealId = null;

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
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|url',
        ]);

        if ($this->editingMealId) {
            $meal = Meal::findOrFail($this->editingMealId);
            $meal->update([
                'name' => $this->name,
                'price' => $this->price,
                'category_id' => $this->category_id,
                'stock' => $this->stock,
                'description' => $this->description,
                'image' => $this->image,
                'is_available' => $this->is_available,
            ]);
            session()->flash('success', 'Meal updated successfully.');
        } else {
            Meal::create([
                'name' => $this->name,
                'price' => $this->price,
                'category_id' => $this->category_id,
                'stock' => $this->stock,
                'description' => $this->description,
                'image' => $this->image,
                'is_available' => $this->is_available,
            ]);
            session()->flash('success', 'Meal added successfully.');
        }

        $this->reset(['name', 'price', 'category_id', 'stock', 'description', 'image', 'editingMealId']);
        $this->is_available = true;
        $this->loadMeals();
    }

    public function edit($mealId)
    {
        $meal = Meal::findOrFail($mealId);
        $this->editingMealId = $meal->id;
        $this->name = $meal->name;
        $this->price = $meal->price;
        $this->category_id = $meal->category_id;
        $this->stock = $meal->stock;
        $this->description = $meal->description;
        $this->image = $meal->image;
        $this->is_available = $meal->is_available;
    }

    public function delete($mealId)
    {
        Meal::findOrFail($mealId)->delete();
        $this->loadMeals();
        session()->flash('success', 'Meal deleted successfully.');
    }

    public function toggleAvailability($mealId)
    {
        $meal = Meal::findOrFail($mealId);
        $meal->update(['is_available' => !$meal->is_available]);
        $this->loadMeals();
    }

    public function cancelEdit()
    {
        $this->reset(['name', 'price', 'category_id', 'stock', 'description', 'image', 'editingMealId']);
        $this->is_available = true;
    }

    public function render()
    {
        return view('livewire.admin.meal-manager', [
            'categories' => Category::all(),
        ]);
    }
}
