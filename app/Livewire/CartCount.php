<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CartCount extends Component
{
    public $count;
    protected $listeners = ['cart-count-update' => 'updateCount'];

    public function mount()
    {
        $this->count = Auth::user()->cart?->cart_quantity;
    }

    public function updateCount()
    {
        $this->count = Auth::user()->cart?->cart_quantity;
    }

    public function render()
    {
        return view('livewire.cart-count');
    }
}
