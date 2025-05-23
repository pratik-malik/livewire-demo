<?php

namespace App\Livewire;

use App\Models\ProductComment;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ProductComments extends Component
{
    public $product;
    public $comment;

    protected function rules()
    {
        return [
            'comment' => 'required',
        ];
    }

    public function submitComment()
    {
        $this->validate();
        ProductComment::create([
            'user_id' => Auth::id() ?? NULL,
            'product_id' => $this->product->id,
            'comment' => $this->comment
        ]);
        $this->reset('comment');
    }

    public function mount($product)
    {
        $this->product = $product;
    }

    public function render()
    {
        return view('livewire.product-comments', [
            'comments' => $this->product->comments
        ]);
    }
}
