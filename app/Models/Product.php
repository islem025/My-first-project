<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class Product extends Model
{
    protected $fillable = [
        'id',
        'name',
        'description',
        'price',
        'discount',
        'stock',
        'sku',
        'brand_id',
        'category_id',
        'status_id',
        'image',
        'image',
        'image',
        'image',
 


    ];

    /**
     * Get the brand that owns the Product
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * Get the category that owns the Product
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the status that owns the Product
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    /**
     * Get the medias for the Product
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function medias()
    {
        return $this->hasMany(Media::class);
    }

    /**
     * Format the price with currency symbol.
     *
     * @param $value
     * @return string
     */
    public function getPriceAttribute($value)
    {
        return number_format($value, 2) . ' €';
    }

    /**
     * Check if the product is on sale.
     *
     * @return bool
     */
    public function isOnSale()
    {
        return $this->promotion > 0;
    }

    /**
     * Set default values before creating the product.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (!$product->image) {
                $product->image = 'default_image.jpg'; // Image par défaut
            }
        
        });
    }

    /**
     * Scope to filter products on sale.
     *
     * @param $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOnSale($query)
    {
        return $query->where('promotion', '>', 0);
    }

 
}
