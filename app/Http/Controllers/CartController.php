<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Ajouter un article au panier
    public function add(Request $request)
    {
        $cart = session()->get('cart', []);
        $product_id = $request->product_id;
        $quantity = $request->quantity ?? 1;

        $product = Product::find($product_id);

        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Produit introuvable.']);
        }

        if (isset($cart[$product_id])) {
            $cart[$product_id]['quantity'] += $quantity;
        } else {
            $cart[$product_id] = [
                'name' => $product->name,
                'price' => $product->final_price,
                'quantity' => $quantity,
            ];
        }

        session()->put('cart', $cart);

        return response()->json(['success' => true]);
    }

    // Afficher les articles du panier
    public function items()
    {
        $cart = session()->get('cart', []);

        $cartItems = [];
        $total = 0;
        $count = 0;

        foreach ($cart as $product_id => $item) {
            $product = Product::find($product_id);
            if (!$product) {
                continue;
            }

            $product->image = $product->image_url; // tu peux adapter ici
            $cartItems[] = [
                'id' => $product_id,
                'quantity' => $item['quantity'],
                'product' => $product,
            ];

            $total += $product->final_price * $item['quantity'];
            $count += $item['quantity'];
        }

        return response()->json([
            'items' => $cartItems,
            'count' => $count,
            'total' => sprintf('%.3f', $total) . ' DT',
        ]);
    }

    // Supprimer un article du panier
   public function remove(Request $request)
{
    $cart = session()->get('cart', []);
    $product_id = $request->product_id;

    if (isset($cart[$product_id])) {
        unset($cart[$product_id]);
        session()->put('cart', $cart);

        // Calcul du nouveau total
        $total = 0;
        foreach ($cart as $id => $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return response()->json([
            'success' => true,
            'message' => 'Article supprimé du panier.',
            'total' => sprintf('%.3f', $total) . ' DT'
        ]);
    }

    return response()->json(['success' => false, 'message' => 'Produit non trouvé dans le panier.']);
}



    // Afficher la page panier
    public function show()
    {
        $cart = session('cart', []);

        $items = [];
        $total = 0;

        foreach ($cart as $product_id => $item) {
            $product = Product::find($product_id);
            if (!$product) {
                continue;
            }

            $lineTotal = $item['quantity'] * $item['price'];

            $items[] = [
                'product' => $product,
                'quantity' => $item['quantity'],
                'unit_price' => $item['price'],
                'line_total' => $lineTotal,
            ];

            $total += $lineTotal;
        }

        return view('cart.show', compact('items', 'total'));
    }

    // Mettre à jour la quantité d'un article
    public function update(Request $request)
    {
        $cart = session()->get('cart', []);
        $product_id = $request->product_id;
        $quantity = $request->quantity;

        if (isset($cart[$product_id])) {
            $cart[$product_id]['quantity'] = $quantity;
            session()->put('cart', $cart);

            $total = 0;
            foreach ($cart as $id => $item) {
                $total += $item['price'] * $item['quantity'];
            }

            $line_total = $cart[$product_id]['price'] * $quantity;

            return response()->json([
                'success' => true,
                'message' => 'Quantité mise à jour avec succès.',
                'total' => sprintf('%.3f', $total) . ' DT',
                'line_total' => sprintf('%.3f', $line_total) . ' DT',
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Produit non trouvé.']);
    }
}