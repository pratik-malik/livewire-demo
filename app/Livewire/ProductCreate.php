<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;
use Spatie\LivewireFilepond\WithFilePond;

class ProductCreate extends Component
{
    use WithFileUploads, WithFilePond;

    public $isModalOpen = false;
    public $count;
    public $title;
    public $price;
    public $stock;
    public $cover;
    public $category;
    public $status;
    public $description;
    public $categories;

    protected function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'cover' => 'required',
            'category' => 'required',
            'description' => 'required'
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
            'category_id' => $this->category,
            'status' => $this->status ?? 0,
            'description' => $this->description
        ]);
        if ($this->cover) {
            $path = $this->cover->store('photos', 'public');
            ProductImage::create([
                'product_id' => $product->id,
                'title' => $path
            ]);
        }
        $this->resetForm();
        $this->dispatch('product-created');
    }

    public function resetForm()
    {
        $this->reset(['title', 'price', 'stock', 'cover']);
        $this->resetValidation();
    }

    public function mount()
    {
        $this->count = Product::count();
        $this->categories = Category::all();
    }

    public function render()
    {
        return view('livewire.product-create');
    }
}
