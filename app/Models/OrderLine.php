<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrderLine extends Model
{
    use HasFactory;
    protected $table = 'order_lines';
    protected $fillable = [
        'order_id',
        'product_name',
        'quantity',
        'unit_price',
        'total_price',
        'product_id'
    ];

    protected $casts = [
        'unit_price' => 'double',
        'total_price' => 'double',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
   
}
