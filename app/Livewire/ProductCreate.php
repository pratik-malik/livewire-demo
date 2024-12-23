<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProductCreate extends Component
{
    use WithFileUploads;

    public $isModalOpen = false;
    public $count;
    public $title;
    public $price;
    public $stock;
    public $cover;

    protected function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ];
    }

    public function save()
    {
        $this->validate();
        $product = Product::create([
            'user_id' => Auth::id(),
            'title' => $this->title,
            'price' => $this->price,
            'stock' => $this->stock,
            'category_id' => "4",
        ]);
        if ($this->cover) {
            $path = $this->cover->store('photos', 'public');
            $image = ProductImage::create([
                'product_id' => $product->id,
                'title' => $path
            ]);
        }
        $this->resetForm();
        $this->dispatch('product-created');
    }

    public function resetForm()
    {
        $this->reset(['title', 'price', 'stock']);
        $this->resetValidation();
    }

    public function mount()
    {
        $this->count = Product::count();
    }

    public function render()
    {
        return view('livewire.product-create');
    }
}
