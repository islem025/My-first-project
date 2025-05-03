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
        'image',
        'active',




    ];
protected $appends = ['final_price'];

    public function getImageUrlAttribute()
    {
        return asset('storage') . '/' . $this->image;
    }
    
    public function getPercentAttribute()
    {
        if (empty($this->discount)) {
            return round(($this->discount/$this->price)*100); 
        } else {
           return false;
        }
    }
    public function getFinalPriceHtmlAttribute()
    {

        if (empty($this->discount)) {
            $html = <<<HTML
                <span class="main-price font-600 text-[18px]">$this->price DT</span>
            HTML;
        } else {
            $html = <<<HTML
                <span class="main-price text-qgray line-through font-600 text-[18px]">$this->price DT</span>
                <span class="offer-price text-qred font-600 text-[18px] ml-2">$this->discount DT</span>
            HTML;
        }


        return $html;
    }
    public function getFinalPriceAttribute()
    {
        if ($this->discount) {
            return $this->discount;
        }
        return $this->price;
    }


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
     * Check if the product is on sale.
     *
     * @return bool
     */
    public function isOnSale()
    {
        return $this->discount > 0;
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
}
