<?php

namespace App\Livewire;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class ProductList extends Component
{
    public $products;
    public $category = 'ALL';

    #[On('categorise-product-list')]
    public function setCategory($id)
    {
        $this->category = $id;
        $this->fetchProducts($id);
    }

    public function mount()
    {
        $this->fetchProducts();
    }

    public function fetchProducts()
    {
        $query = Product::query();
        if($this->category != "ALL") {
            $query->where('category_id', $this->category);
        }
        $this->products = $query->orderBy('id', 'desc')->get();
    }

    public function render()
    {
        return view('livewire.product-list', [
            'favourites' => Auth::user()?->favouritePost?->pluck('product_id')->toArray()
        ]);
    }
}
