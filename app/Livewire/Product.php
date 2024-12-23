<?php

namespace App\Livewire;

use App\Models\Product as ProductModel;
use Livewire\Attributes\On;
use Livewire\Component;

class Product extends Component
{
    public $products;
    public $currentPage = 1;

    public function mount() {
        $this->products = $this->getList()->items();
    }

    #[On('product-created')]
    public function refreshList() {
        $this->products = $this->getList()->items();
    }

    public function getList() {
        return ProductModel::orderBy('id', 'desc')->paginate(5, ['*'], 'page', $this->currentPage);
    }

    public function goToPage($page)
    {
        $this->currentPage = $page;
        $this->refreshList();
    }

    public function render()
    {
        return view('livewire.product');
    }
}
