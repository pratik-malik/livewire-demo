<?php

namespace App\Livewire;

use App\Models\FavouriteProduct;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class FavouritiseProduct extends Component
{
    public $productId;
    public $favourites;
    public $isFavourite;

    public function mount($productId)
    {
        $this->productId = $productId;
        $this->favourites = Auth::user()?->favouritePost->pluck('product_id')->toArray();
        if (!empty($favourites)) {
            $this->isFavourite = in_array($this->productId, $this->favourites);
        }
    }

    public function addToFavourite()
    {
        if (empty(Auth::user())) {
            $this->dispatch('openLoginModal');
        } else {
            FavouriteProduct::updateOrCreate([
                'user_id' => Auth::id(),
                'product_id' => $this->productId
            ]);
            $this->toggleFavourite();
        }
    }

    public function removeFromFavourite()
    {
        Auth::user()->favouritePost->where('product_id', $this->productId)->first()->delete();
        $this->toggleFavourite();
    }

    public function toggleFavourite()
    {
        $this->isFavourite = !$this->isFavourite;
    }

    public function render()
    {
        return view('livewire.favouritise-product');
    }
}
