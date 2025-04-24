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
                'quantity' => $quantity,
                'name' => $product->name,
                'price' => $product->final_price, // ou $product->price selon ton modèle
            ];
        }

        session()->put('cart', $cart);
        return response()->json(['success' => true]);
    }

    // Afficher les articles du panier (pour AJAX)
    public function items()
    {
        $cart = session()->get('cart', []);
        $cartItems = [];
        $total = 0;
        $count = 0;

        foreach ($cart as $product_id => $item) {
            $product = Product::find($product_id);
            if ($product) {
                $cartItems[] = [
                    'id' => $product_id,
                    'quantity' => $item['quantity'],
                    'product' => $product
                ];
                if (isset($item['price'])) {
                    $total += $item['price'] * $item['quantity'];
                }
                $count += $item['quantity'];
            }
        }

        return response()->json([
            'items' => $cartItems,
            'count' => $count,
            'total' => sprintf('%.3f', $total) . ' DT'
        ]);
    }

    // Supprimer un article du panier
    public function remove(Request $request)
    {
        $cart = session()->get('cart', []);
        $product_id = $request->item_id;

        if (isset($cart[$product_id])) {
            unset($cart[$product_id]);
            session()->put('cart', $cart);
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false]);
    }

    // Afficher la page panier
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

            if (isset($item['price'])) {
                $lineTotal = $item['quantity'] * $item['price'];
                $items[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['price'],
                    'line_total' => $lineTotal,
                ];
                $total += $lineTotal;
            }
        }

        return view('cart.show', compact('items', 'total'));
    }

    // Mettre à jour la quantité d'un article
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
                if (isset($item['price'])) {
                    $total += $item['price'] * $item['quantity'];
                }
            }

            // Calculer le montant de la ligne spécifique pour l'item mis à jour
            if (isset($cart[$product_id]['price'])) {
                $line_total = $cart[$product_id]['price'] * $cart[$product_id]['quantity'];
            } else {
                $line_total = 0;
            }

            // Renvoyer la réponse JSON avec un message de succès, le nouveau total, et le montant de la ligne
            return response()->json([
                'success' => true,
                'message' => 'Quantité mise à jour avec succès.',
                'total' => sprintf('%.3f', $total) . ' DT',
                'line_total' => sprintf('%.3f', $line_total) . ' DT'
            ]);
        }

        // Si l'article n'est pas trouvé, renvoyer une réponse d'échec
        return response()->json(['success' => false, 'message' => 'Produit non trouvé.']);
    }
}
