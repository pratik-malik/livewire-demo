<?php

namespace App\Livewire;

use App\Models\Product;
use Livewire\Component;

class ProductDetail extends Component
{
    public $product;
    public $rating;

    public function mount($product)
    {
        $this->product = Product::find($product);
        $this->rating = 4;
    }
    public function render()
    {
        return view('livewire.product-detail');
    }
}
