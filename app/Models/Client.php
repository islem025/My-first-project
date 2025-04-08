<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Client extends Authenticatable
{
    // Define the mass assignable attributes
    protected $fillable = [
        'first_name', 'last_name', 'email', 'phone', 'password', 'country', 'address', 'city', 'postcode',
    ];

    // Hide sensitive fields when the model is serialized (e.g., for JSON output)
    protected $hidden = [
        'password', 'remember_token',
    ];

    // Optional: Cast attributes to specific types, such as date or boolean
    protected $casts = [
        'email_verified_at' => 'datetime', // If you plan to use email verification
    ];

    // Optionally, you can add additional functions or accessors/mutators here
}
