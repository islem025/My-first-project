<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    // Afficher la page de paiement avec formulaire de carte de crédit
    public function showCardPaymentForm()
    {
        $cart = session()->get('cart', []);
        $total = 0;

        // Calcul du total du panier
        foreach ($cart as $item) {
            if (isset($item['price']) && isset($item['quantity'])) {
                $total += $item['price'] * $item['quantity'];
            }
        }
        return view('cart.credit-card', compact('cart', 'total'));
    }

    // Méthode show() pour rediriger vers showCardPaymentForm
    public function show()
    {
        return $this->showCardPaymentForm();
    }

    // Compléter le paiement
    public function complete(Request $request)
    {
        // Validation des informations de carte de crédit
        $validated = $request->validate([
            'card_number' => 'required|digits:16',
            'card_expiry' => 'required|date_format:m/y',
            'card_cvc' => 'required|digits:3',
            'card_name' => 'required|string|max:255',
        ]);

        // Simulation de paiement, par exemple via Stripe ou PayPal
        // Après paiement, vider le panier
        session()->forget('cart');

        // Rediriger vers la confirmation de commande après un paiement réussi
        return redirect()->route('order.confirmation')->with('success', 'Paiement réussi et panier vidé.');
    }
}
