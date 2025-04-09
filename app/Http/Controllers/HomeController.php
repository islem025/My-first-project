<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class HomeController extends Controller
{
    // Méthodes publiques (accessibles sans authentification)
    
    public function welcome()
    {
        $NewArrivals = Product::where('status_id', '=', 1)
            ->orderBy('id', 'DESC')
            ->limit(8)
            ->get();

        $TopSellingProducts = Product::where('status_id', '=', 1)
            ->limit(4)
            ->get();

        return view('welcome', compact('NewArrivals', 'TopSellingProducts'));
    }

    
   
}