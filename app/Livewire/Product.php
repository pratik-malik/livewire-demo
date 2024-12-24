<?php

namespace App\Livewire;

use App\Models\Product as ProductModel;
use Livewire\Attributes\On;
use Livewire\Component;

class Product extends Component
{

    protected $listeners = [
        'new-role-created' => '$refresh'
    ];

    public function render()
    {
        return view('livewire.product', [
            'products' => ProductModel::paginate(5)
        ]);
    }
}
