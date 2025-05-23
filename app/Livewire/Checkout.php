<?php

namespace App\Livewire;

use App\Models\Cart as ModelsCart;
use App\Models\CartProduct;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;

class Checkout extends Component
{
    public $cart;
    public $name;
    public $email;

    public function mount()
    {
        $this->name = auth()->user()->name;
        $this->email = auth()->user()->email;
        $this->cart = ModelsCart::where('user_id', Auth::id())->first();
    }

    public function render()
    {
        return view('livewire.checkout');
    }
}
