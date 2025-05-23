<?php

namespace App\Livewire;

use App\Models\Category;
use Livewire\Component;

class CategoryTabs extends Component
{
    public $categories;
    public $active;

    public function mount($id)
    {
        $this->active = $id;
        $this->categories = Category::all();
    }

    public function changeCategory($categoryId)
    {
        $this->dispatch('categorise-product-list', id: $categoryId);
        $this->active = $categoryId;
    }

    public function render()
    {
        return view('livewire.category-tabs');
    }
}
