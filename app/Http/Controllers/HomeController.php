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
        $NewArrivals = Product::where('active', '=', true)
            ->orderBy('id', 'DESC')
            ->limit(8)
            ->get();
    
        $TopSellingProducts = Product::where('active', '=', true)
            ->limit(4)
            ->get();
    
        return view('welcome', compact('NewArrivals', 'TopSellingProducts'));
    }
    
    public function index()
    {
        return view('checkout.confirmer-commande');  // Assurez-vous que la vue 'home' existe
    }
    
   
}