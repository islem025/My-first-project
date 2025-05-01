<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

 
    protected $fillable = [
        'user_id',
        'status',
        'total_amount',
        'shipping_address',
        'payment_method',
        'full_name',
        'city',
        'phone',
    ];
    
    protected $casts = [
        'total_amount' => 'double',
        'status' => 'string',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderLines()
    {
        return $this->hasMany(OrderLine::class);
    }

    public function items()
    {
        return $this->hasMany(OrderLine::class);
    }
    

}


