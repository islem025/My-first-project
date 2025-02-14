<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Media extends Model
{
    use HasFactory; // Applique le trait HasFactory

    protected $fillable = ['product_id', 'image'];

    // Relation avec Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}