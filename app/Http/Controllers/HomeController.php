<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    // Méthodes publiques (accessibles sans authentification)
    
  public function welcome()
{
    $NewArrivals = Product::where('active', true)
        ->orderBy('id', 'DESC')
        ->limit(8)
        ->get();

    $TopSellingProducts = Product::select(
    'products.id',
    'products.name',
    'products.price',
    'products.image',
    DB::raw('SUM(order_lines.quantity) as total_sold')
)
->join('order_lines', 'products.id', '=', 'order_lines.product_id')
->where('products.active', true)
->groupBy('products.id', 'products.name', 'products.price', 'products.image')
->orderByDesc('total_sold')
->limit(4)
->get();

    return view('welcome', compact('NewArrivals', 'TopSellingProducts'));
}
    public function index()
    {
        return view('checkout.confirmer-commande');  // Assurez-vous que la vue 'home' existe
    }
    
  


   
}