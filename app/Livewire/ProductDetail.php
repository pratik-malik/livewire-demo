<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\ProductRating;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ProductDetail extends Component
{
    public $product;
    public $rating;

    public function mount($product)
    {
        $this->product = Product::find($product);
        $this->rating = $this->product->total_rating;
    }

    public function setRating($rating)
    {
        if (empty(Auth::user())) {
            $this->dispatch('openLoginModal');
        } else {
            ProductRating::updateOrCreate([
                'user_id' => Auth::id() ?? NULL,
                'product_id' => $this->product->id
            ],
            [
                'rating' => $this->rating
            ]);
            $this->rating = $this->product->total_rating;
        }
    }

    public function render()
    {
        return view('livewire.product-detail');
    }
}
