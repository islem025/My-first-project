<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand; 
use App\Models\status;// Ajoutez cette ligne au début du fichier
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   // Dans votre contrôleur
public function search()
{
    $products = Product::query();

    // Filter by keywords
    if (request()->has('keywords') && request('keywords') !== '') {
        $keywords = request('keywords');
        $products->where('name', 'LIKE', "%{$keywords}%")
                ->orWhere('description', 'LIKE', "%{$keywords}%");
    }
    // Filter by categories
    if (request()->has('categories')) {
        $products->whereIn('category_id', request('categories'));
    }

    // Filter by brands
    if (request()->has('marques')) {
        $products->whereIn('brand_id', request('marques'));
    }

    // Filter by price range
    if (request()->has('min_price')) {
        $products->where('price', '>=', request('min_price'));
    }
    if (request()->has('max_price')) {
        $products->where('price', '<=', request('max_price'));
    }

    // Filter by status (actif)
    $products = $products->where('active', true)
        ->orderBy('id', 'DESC')
        ->paginate(5);

    $categories = Category::all(); // Récupérer toutes les catégories
    $marques = Brand::all();

    return view('products.search', compact('products', 'categories', 'marques'));
}



    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
 
        return view('products.show', compact('product'));
    }






    
}
