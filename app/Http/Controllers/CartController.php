<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function add(Request $request)
    {

        $cart = session()->get('cart', []);
        $product_id = $request->product_id;
        $quantity = $request->quantity;

        if (isset($cart[$product_id])) {
            $cart[$product_id]['quantity'] += $quantity;
        } else {
            $cart[$product_id] = [
                'quantity' => $quantity
            ];
        }

        session()->put('cart', $cart);
        return response()->json(['success' => true]);
    }


    public function items()
    {
        // Get cart from session
        $cart = session()->get('cart', []);

        $cartItems = [];
        $total = 0;
        $count = 0;

        // Get product details for each cart item
        foreach ($cart as $product_id => $item) {
            $product = Product::find($product_id);
            $product->final_price = $product->final_price;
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

    public function remove(Request $request)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$request->item_id])) {
            unset($cart[$request->item_id]);
            session()->put('cart', $cart);
            return response()->json(['success' => true]);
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
            ];

            $total += $lineTotal;
        }

        return view('cart.show', compact('items', 'total'));
    }
    public function update(Request $request)
    {
        // Récupérer le panier à partir de la session
        $cart = session()->get('cart', []);
        // Vérifier si l'article existe dans le panier
        $product_id = $request->product_id;
        $quantity = $request->quantity;
    
        if (isset($cart[$product_id])) {
            // Mettre à jour la quantité de l'article
            $cart[$product_id]['quantity'] = $quantity;
            session()->put('cart', $cart);
    
            // Calculer le total du panier après la mise à jour
            $total = 0;
            foreach ($cart as $product_id => $item) {
                $total += $item['quantity'] * Product::find($product_id)->final_price;
            }
    
            // Calculer le montant de la ligne spécifique pour l'item mis à jour
            $line_total = $cart[$product_id]['quantity'] * Product::find($product_id)->final_price;
    
            // Renvoyer la réponse JSON avec un message de succès, le nouveau total, et le montant de la ligne
            return response()->json([
                'success' => true,
                'message' => 'Quantité mise à jour avec succès.',
                'total' => $total . ' DT',
                'line_total' => sprintf('%.3f', $line_total) . ' DT'
            ]);
        }
    
        // Si l'article n'est pas trouvé, renvoyer une réponse d'échec
        return response()->json(['success' => false, 'message' => 'Produit non trouvé.']);
    }
    
    
}

