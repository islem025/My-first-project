<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand; 
use App\Models\status;// Ajoutez cette ligne au début du fichier


use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function search()
{
    $products = Product::where('status_id', 1)
        ->orderBy('id', 'DESC')
        ->paginate(12);

    $categories = Category::all(); // Récupérer toutes les catégories
    $marques = Brand::all(); 
    $statuses = Status::all();
    
    
    return view('products.search', compact('products', 'categories', 'marques','statuses'));
}


    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    
}
