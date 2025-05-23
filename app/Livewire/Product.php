<?php

namespace App\Livewire;

use App\Models\Product as ProductModel;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class Product extends Component
{
    use WithPagination, WithoutUrlPagination;

    protected $listeners = [
        'new-role-created' => '$refresh',
        'product-created' => '$refresh'
    ];

    public function render()
    {
        return view('livewire.product', [
            'products' => ProductModel::paginate(5)
        ]);
    }
}
