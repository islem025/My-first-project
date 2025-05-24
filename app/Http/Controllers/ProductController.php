<?php


namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Status; // Correction ici (S majuscule)
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   

public function search(Request $request)
{
    $query = Product::query();

    // Filtre par mots-clés (nom ou description)
    if ($request->filled('keywords')) {
        $keywords = $request->input('keywords');
        $query->where(function($q) use ($keywords) {
            $q->where('name', 'LIKE', "%{$keywords}%")
              ->orWhere('description', 'LIKE', "%{$keywords}%");
        });
    }

    // Filtre par catégories
    if ($request->filled('categories') && is_array($request->categories)) {
        $query->whereIn('category_id', $request->categories);
    }

    // Filtre par marques
    if ($request->filled('marques') && is_array($request->marques)) {
        $query->whereIn('brand_id', $request->marques);
    }

    // Filtre par prix
   if (is_numeric($request->min_price)) {
    $query->where('price', '>=', $request->min_price);
}
if (is_numeric($request->max_price)) {
    $query->where('price', '<=', $request->max_price);
}


    // Filtre par status
    if ($request->filled('statuses') && is_array($request->statuses)) {
        $query->whereIn('status_id', $request->statuses);
    }

    // Pagination
    $perPage = $request->input('per_page', 20);
    $products = $query->orderByDesc('id')->paginate($perPage)->appends($request->query());

    // Chargement des filtres pour la vue
    $categories = Category::all();
    $marques = Brand::all();
    $statuses = Status::all();

    return view('products.search', compact('products', 'categories', 'marques', 'statuses'));
}

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }
}