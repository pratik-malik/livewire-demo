<?php

namespace App\Livewire;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class ProductList extends Component
{
    use WithPagination;

    public $category = 'ALL';
    public $perPage = 6;

    protected $listeners = ['loadMoreProducts', 'categorise-product-list' => 'setCategory'];

    public function setCategory($id)
    {
        $this->resetPage();
        $this->category = $id;
    }

    public function render()
    {
        $query = Product::query();

        if ($this->category !== "ALL") {
            $query->where('category_id', $this->category);
        }

        $products = $query->orderBy('id', 'asc')->paginate($this->perPage);

        return view('livewire.product-list', [
            'products' => $products,
            'favourites' => Auth::user()?->favouritePost?->pluck('product_id')->toArray(),
        ]);
    }

    public function loadMoreProducts()
    {
        $this->perPage += 6;
    }
}
