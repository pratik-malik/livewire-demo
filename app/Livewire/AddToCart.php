<?php

namespace App\Livewire;

use App\Models\Cart;
use App\Models\CartProduct;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class AddToCart extends Component
{
    public $product;

    public function mount($product)
    {
        $this->product = $product;
    }

    public function addToCart($productId)
    {
        $cart = Cart::firstOrCreate([
            'user_id' => auth()->id(),
        ]);
        CartProduct::updateOrCreate(
            [
                'cart_id' => $cart->id,
                'product_id' => $productId,
            ],
            [
                'quantity' => DB::raw('quantity + 1'),
            ]
        );
    }

    public function render()
    {
        return view('livewire.add-to-cart');
    }
}
