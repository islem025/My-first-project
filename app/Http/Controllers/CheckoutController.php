<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    // Afficher la page du panier
    public function showCart()
    {
        $cart = session()->get('cart', []);
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('cart.credit-card', compact('cart', 'total'));
    }

    // Ajouter un article au panier
    public function addToCart(Request $request)
    {
        $productId = $request->input('product_id');
        $quantity = $request->input('quantity', 1);

        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $quantity;
        } else {
            $cart[$productId] = [
                'quantity' => $quantity,
                'name' => $request->input('product_name'),
                'price' => $request->input('product_price'),
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Produit ajouté au panier');
    }

    // Vider le panier
    public function clearCart()
    {
        session()->forget('cart');
        return redirect()->route('cart.show')->with('success', 'Panier vidé');
    }

    // Compléter le paiement
    public function complete(Request $request)
    {
        $validated = $request->validate([
            'card_number' => 'required|digits:16',
            'card_expiry' => 'required',
            'card_cvc' => 'required|digits:3',
            'card_name' => 'required|string|max:255',
        ]);

        // Ici tu pourrais appeler un service de paiement type Stripe...

        session()->forget('cart');

        return redirect()->route('order.confirmation')->with('success', 'Paiement réussi et panier vidé.');
    }
}
