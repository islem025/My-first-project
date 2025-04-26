<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    // Méthodes pour gérer le panier
    public function add(Request $request)
    {
        $product = \App\Models\Product::find($request->product_id);
        $cart = session()->get('cart', []);
    
        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $request->quantity;
        } else {
            $cart[$product->id] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'price' => $product->final_price, // Ajoutez le prix ici
                'quantity' => $request->quantity,
                'image_url' => $product->image_url ?? 'images/default.jpg', // Si besoin
            ];
        }
    
        session()->put('cart', $cart);
        return response()->json(['success' => true]);
    }
    
public function remove(Request $request)
{
    $cart = session()->get('cart', []);

    if (isset($cart[$request->product_id])) {
        unset($cart[$request->product_id]);
        session()->put('cart', $cart);
        return response()->json(['success' => true]);
    }

    return response()->json(['success' => false]);
}

public function update(Request $request)
{
    $cart = session()->get('cart', []);
    $product_id = $request->product_id;
    $quantity = $request->quantity;

    if (isset($cart[$product_id])) {
        $cart[$product_id]['quantity'] = $quantity;
        session()->put('cart', $cart);

        // Calculer le total du panier après la mise à jour
        $total = 0;
        foreach ($cart as $item) {
            $product = Product::find($item['product_id']);
            if ($product) {
                $total += $product->final_price * $item['quantity'];
            }
        }

        return response()->json([
            'success' => true,
            'total' => $total . ' DT'
        ]);
    }

    return response()->json(['success' => false]);
}

public function show()
{
    $cart = session('cart', []);

    $items = [];
    $total = 0;

    foreach ($cart as $productId => $item) {
        $product = Product::find($productId);
        if (!$product) {
            continue; // ignore les produits supprimés de la BDD
        }

        $lineTotal = $item['quantity'] * $product->final_price;

        $items[] = [
            'product' => $product,
            'quantity' =>  $item['quantity'],
            'unit_price' => $product->final_price,
            'line_total' => $lineTotal,
            'image_url' => $product->image_url ?? 'images/default.jpg',
        ];

        $total += $lineTotal;
    }

    return view('cart.show', compact('items', 'total'));
}
// Dans CartController.php

public function items()
{
    // Code pour afficher les items du panier en JSON ou autre format
    $cart = session()->get('cart', []);

    $cartItems = [];
    $total = 0;
    $count = 0;

    foreach ($cart as $product_id => $item) {
        $product = Product::find($product_id);
        if ($product) {
            $product->image = $product->image_url;
            $cartItems[] = [
                'id' => $product_id,
                'quantity' => $item['quantity'],
                'product' => $product
            ];
            $total += $product->final_price * $item['quantity'];
            $count += $item['quantity'];
        }
    }

    return response()->json([
        'items' => $cartItems,
        'count' => $count,
        'total' => $total . ' DT'
    ]);
}


}