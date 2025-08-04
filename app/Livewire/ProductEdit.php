<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductComment;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Spatie\LivewireFilepond\WithFilePond;

class ProductEdit extends Component
{
    use WithFileUploads, WithFilePond;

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
            'title' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category' => 'required',
            'description' => 'required',
            'status' => 'nullable|boolean'
        ];
    }

    public function save()
    {
        $this->validate();
        $product = Product::find($this->product->id);
        $product->title = $this->title;
        $product->price = $this->price;
        $product->stock = $this->stock;
        $product->category_id = $this->category;
        $product->description = $this->description;
        $product->status = $this->status ? 1 : 0;
        $product->save();

        if ($this->cover) {
            if ($this->product->coverPhoto) {
                Storage::disk('public')->delete($this->product->coverPhoto);
            }
            $path = $this->cover->store('photos', 'public');

            $image = ProductImage::where('product_id', $this->product->id)->first();
            $image->title = $path;
            $image->save();
            $this->currentCover = asset('storage/' . $image->title);
        }
        Session::flash('product-updated', 'Product updated!');
    }

    public function mount(Product $id)
    {
        $this->product = $id;
        $this->categories = Category::all();
        $this->title = $this->product->title;
        $this->price = $this->product->price;
        $this->stock = $this->product->stock;
        $this->description = $this->product->description;
        $this->category = $this->product->category_id;
        $this->currentCover = $this->product->coverPhoto;
        $this->status = $this->product->status ? 1 : 0;
        $this->groupedComments = $this->product->comments()
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function render()
    {
        return view('livewire.product-edit');
    }
}
