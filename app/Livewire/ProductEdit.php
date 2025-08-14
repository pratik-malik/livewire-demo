<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Session;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;

class ProductEdit extends Component
{
    use WithFileUploads;

    public $product;
    public $title;
    public $price;
    public $stock;
    public $cover;
    public $category;
    public $status;
    public $description;
    public $categories;
    public $currentCover;
    public $groupedComments;

    protected function rules()
    {
        return [
            'title'       => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'category'    => 'required|exists:categories,id',
            'description' => 'required|string',
            'status'      => 'nullable|boolean',
            'cover'      => 'nullable|image|max:10240', // 10MB Max
        ];
    }

    public function save()
    {
        $this->validate();

        $this->product->update([
            'title'       => $this->title,
            'price'       => $this->price,
            'stock'       => $this->stock,
            'category_id' => $this->category,
            'description' => $this->description,
            'status'      => $this->status ? 1 : 0,
        ]);

        if ($this->cover) {
            // Keep original filename but ensure it's unique
            $extension    = $this->cover->getClientOriginalExtension();

            // Make a safe unique filename
            $fileName = Str::slug($this->product->id) . '-' . time() . '.' . $extension;

            // Store in public/photos with custom name
            $path = $this->cover->storeAs('photos', $fileName, 'public');

            ProductImage::create([
                'product_id' => $this->product->id,
                'path'       => $path,
                'title'      => $fileName,
            ]);

            $this->refresh();

        }
        Session::flash('product-updated', 'Product updated!');
    }

    public function refresh()
    {
        $this->reset(['title', 'price', 'stock', 'description', 'category', 'status', 'cover']);
        $this->currentCover = $this->product->coverPhoto;
    }

    public function mount(Product $id)
    {
        $this->product = $id;
    }

    public function render()
    {
        $this->categories    = Category::all();
        $this->title         = $this->product->title;
        $this->price         = $this->product->price;
        $this->stock         = $this->product->stock;
        $this->description   = $this->product->description;
        $this->category      = $this->product->category_id;
        $this->currentCover  = $this->product->coverPhoto;
        $this->status        = $this->product->status ? 1 : 0;

        $this->groupedComments = $this->product->comments()
            ->orderBy('created_at', 'desc')
            ->get();
        return view('livewire.product-edit');
    }
}
