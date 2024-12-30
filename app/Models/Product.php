<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'title',
        'price',
        'stock',
        'status',
        'category_id',
        'description',
    ];

    public function getCoverPhotoAttribute()
    {
        return !empty($this->cover) ? asset('storage/' . $this->cover->title) : asset('storage/placeholder/600x400.png');
    }

    public function cover(): HasOne
    {
        return $this->hasOne(ProductImage::class);
    }

    /**
     * Get all of the comments for the Product
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function comments(): HasMany
    {
        return $this->hasMany(ProductComment::class);
    }
}
