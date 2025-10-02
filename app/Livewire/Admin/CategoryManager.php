<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Category;

class CategoryManager extends Component
{
    public $name;
    public $categories;

    public function mount()
    {
        $this->categories = Category::all();
    }

    public function save()
    {
        $this->validate(['name' => 'required|string|max:255']);
        Category::create(['name' => $this->name]);
        $this->name = '';
        $this->categories = Category::all();
        session()->flash('success', 'Category added.');
    }

    public function render()
    {
        return view('livewire.admin.category-manager');
    }
}
