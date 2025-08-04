<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = ['user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cartProducts()
    {
        return $this->hasMany(CartProduct::class);
    }

    public function getCartPriceAttribute()
    {
        if ($this->cartProducts) {
            return $this->cartProducts->sum(fn($item) => $item->product->price * $item->quantity);
        }

        return 0;
    }

    public function getCartQuantityAttribute()
    {
        if ($this->cartProducts) {
            return $this->cartProducts->sum(fn($item) => $item->quantity);
        }

        return 0;
    }

}
