<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function search()
    {
        $products = Product::where('status_id','=',1)
        ->orderBy('id','DESC')
        ->paginate(12);

        return view('products.search', compact('products'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    
}
