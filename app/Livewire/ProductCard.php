<?php

namespace App\Livewire;

use Livewire\Component;

class ProductCard extends Component
{
    public $product;
    public $isFavourite;

    public function showDetail()
    {
        $this->redirectRoute('detail', ['product' => $this->product->id]);
    }

    public function mount($product, $favourites)
    {
        $this->product = $product;
        if(!empty($favourites))
            $this->isFavourite = in_array($product->id, $favourites);
    }

    public function render()
    {
        return view('livewire.product-card');
    }
}
