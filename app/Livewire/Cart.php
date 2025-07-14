<?php

namespace App\Livewire;

use App\Models\Cart as ModelsCart;
use App\Models\CartProduct;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;

class Cart extends Component
{
    public $cart;
    public $cartItems;
    public $originalPrice;
    public $tax = 5;
    public $taxedPrice;
    public $voucher;
    public $voucherAmount;
    public $deliveryCharge = 0;
    public $total = 500;

    public function mount()
    {
        $this->cart = ModelsCart::where('user_id', Auth::id())->where('processed', 0)->first();
        $this->cartItems = $this->cart?->cartProducts ?? collect();
        $this->calculatetPrices();
    }

    protected function rules()
    {
        return [
            'voucher' => 'required|string|max:10',
        ];
    }

    public function resetForm()
    {
        $this->reset(['voucher']);
        $this->resetValidation();
    }

    public function addPromoCode()
    {
        $this->validate();
        $this->voucherAmount += 500;
        $this->resetForm();
    }

    public function refreshCartItems()
    {
        $this->cartItems = $this->cart->cartProducts;
        $this->calculatetPrices();
    }

    public function updateCart($type, $itemId)
    {
        $product = CartProduct::find($itemId);

        if ($product) {
            if ($type === 'increment') {
                $product->increment('quantity');
            } else {
                if ($product->quantity > 1) {
                    $product->decrement('quantity');
                } else {
                    $product->delete();
                }
            }
        }

        // Refresh only if cart exists
        if ($this->cart->exists) {
            $this->refreshCartItems();
        }
    }

    public function calculatetPrices()
    {
        $this->deliveryCharge = 0 < $this->originalPrice && $this->originalPrice < 10000 ? 500 : 0;
        $this->originalPrice = $this->cart->cartPrice;
        $this->taxedPrice = (($this->originalPrice  - $this->voucherAmount) * $this->tax) / 100;
        $this->total = $this->originalPrice + $this->taxedPrice + $this->deliveryCharge;
    }

    public function render()
    {
        return view('livewire.cart');
    }
}
