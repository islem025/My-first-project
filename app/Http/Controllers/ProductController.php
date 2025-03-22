<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;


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
    
    

    return view('products.search', compact('products', 'categories'));
}


    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    
}
