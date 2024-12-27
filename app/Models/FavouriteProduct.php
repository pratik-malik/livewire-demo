<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FavouriteProduct extends Model
{
    protected $fillable = ['user_id', 'product_id'];

    /**
     * Get the product associated with the FavouriteProduct
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function product(): HasOne
    {
        return $this->hasOne(Product::class);
    }

    /**
     * Get the user associated with the FavouriteProduct
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }
}
