<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Category;

class CategoryManager extends Component
{
    public $name, $description;
    public $categories;
    public $editingCategoryId = null;

    public function mount()
    {
        $this->categories = Category::all();
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($this->editingCategoryId) {
            $category = Category::findOrFail($this->editingCategoryId);
            $category->update([
                'name' => $this->name,
                'description' => $this->description,
            ]);
            session()->flash('success', 'Category updated successfully.');
        } else {
            Category::create([
                'name' => $this->name,
                'description' => $this->description,
            ]);
            session()->flash('success', 'Category added successfully.');
        }

        $this->reset(['name', 'description', 'editingCategoryId']);
        $this->categories = Category::all();
    }

    public function edit($categoryId)
    {
        $category = Category::findOrFail($categoryId);
        $this->editingCategoryId = $category->id;
        $this->name = $category->name;
        $this->description = $category->description;
    }

    public function delete($categoryId)
    {
        Category::findOrFail($categoryId)->delete();
        $this->categories = Category::all();
        session()->flash('success', 'Category deleted successfully.');
    }

    public function cancelEdit()
    {
        $this->reset(['name', 'description', 'editingCategoryId']);
    }

    public function render()
    {
        return view('livewire.admin.category-manager');
    }
}
