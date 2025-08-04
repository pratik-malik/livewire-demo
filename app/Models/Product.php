<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    use HasFactory;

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
        return !empty($this->cover) ? "https://picsum.photos/1280/720?random=" . $this->cover->title : asset('storage/placeholder/600x400.png');
    }

    public function cover(): HasOne
    {
        return $this->hasOne(ProductImage::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    public function getTotalRatingAttribute()
    {
        return count($this->productRatings) > 0 ? round($this->productRatings->sum('rating') / $this->productRatings->count()) : 0;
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

    /**
     * Get all of the productRatings for the Product
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function productRatings(): HasMany
    {
        return $this->hasMany(ProductRating::class);
    }

    public function cartProduct(): HasOne
    {
        return $this->hasOne(CartProduct::class, 'product_id', 'id');
    }
}
