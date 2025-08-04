<?php

namespace App\Livewire;

use App\Models\Cart;
use App\Models\CartProduct;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Lazy;
use Livewire\Component;

#[Lazy]
class ProductCard extends Component
{
    public $product;
    public $isFavourite;
    public $quantityInCart = 0;
    public $userCart;

    public function mount($product, $favourites)
    {
        $this->product = $product;

        if (!empty($favourites)) {
            $this->isFavourite = in_array($product->id, $favourites);
        }

        if (Auth::user()) {
            $this->userCart = Cart::firstOrCreate([
                'user_id' => Auth::id(),
                'processed' => 0,
            ]);
        }
    }

    public function showDetail()
    {
        $this->redirectRoute('detail', ['product' => $this->product->id]);
    }

    public function checkCart()
    {
        if ($this->userCart) {
            $this->quantityInCart = $this->userCart->cartProducts()
                ->where('product_id', $this->product->id)
                ->sum('quantity');
            $this->dispatch('cart-count-update');
        }
    }

    public function addToCart($productId)
    {
        $this->userCart = Cart::firstOrCreate([
            'user_id' => Auth::id(),
            'processed' => 0,
        ]);

        CartProduct::updateOrCreate(
            [
                'cart_id' => $this->userCart->id,
                'product_id' => $productId,
            ],
            [
                'quantity' => DB::raw('quantity + 1'),
            ]
        );

        $this->checkCart();
    }

    public function updateCart($type, $productId)
    {
        if (!$this->userCart) {
            return;
        }

        $cartProduct = $this->userCart->cartProducts()
            ->where('product_id', $productId)
            ->first();

        if (!$cartProduct) {
            return;
        }

        if ($type === 'increment') {
            $cartProduct->increment('quantity');
        }

        if ($type === 'decrement') {
            if ($cartProduct->quantity > 1) {
                $cartProduct->decrement('quantity');
            } else {
                $cartProduct->delete();
            }
        }

        $this->checkCart();
    }

    public function placeholder()
    {
        return  <<<'HTML'
            <div class="w-full h-full max-w-md bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700">
                <div class="relative">
                    <div class="m-8 flex h-48 items-center justify-center rounded-lg bg-gray-300 dark:bg-gray-700 animate-pulse">
                        <svg class="h-10 w-10 text-gray-200 dark:text-gray-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 20">
                            <path d="M14.066 0H7v5a2 2 0 0 1-2 2H0v11a1.97 1.97 0 0 0 1.934 2h12.132A1.97 1.97 0 0 0 16 18V2a1.97 1.97 0 0 0-1.934-2ZM10.5 6a1.5 1.5 0 1 1 0 2.999A1.5 1.5 0 0 1 10.5 6Zm2.221 10.515a1 1 0 0 1-.858.485h-8a1 1 0 0 1-.9-1.43L5.6 10.039a.978.978 0 0 1 .936-.57 1 1 0 0 1 .9.632l1.181 2.981.541-1a.945.945 0 0 1 .883-.522 1 1 0 0 1 .879.529l1.832 3.438a1 1 0 0 1-.031.988Z" />
                            <path d="M5 5V.13a2.96 2.96 0 0 0-1.293.749L.879 3.707A2.98 2.98 0 0 0 .13 5H5Z" />
                        </svg>
                    </div>
                </div>
                <div class="px-5 pb-5 animate-pulse">
                    <div class="mb-4 h-5 w-48 rounded-md bg-gray-200 dark:bg-gray-700"></div>
                    <div class="flex items-center justify-between">
                        <div class="h-8 w-24 rounded-md bg-gray-200 dark:bg-gray-700"></div>
                        <div class="h-8 w-24 rounded-md bg-gray-200 dark:bg-gray-700"></div>
                    </div>
                </div>
            </div>
        HTML;
    }

    public function render()
    {
        $this->checkCart();
        return view('livewire.product-card');
    }
}
