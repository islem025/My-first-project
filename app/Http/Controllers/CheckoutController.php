<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Product;

class CheckoutController extends Controller
{
    public function show()
    {
        // Exemple si vous stockez le panier en session
        $cart = session('cart', []);
    
        $items = [];
        $total = 0;
    
        foreach ($cart as $productId => $item) {
            $product = \App\Models\Product::find($productId);
            if (!$product) continue;
    
            $lineTotal = $item['quantity'] * $product->final_price;
    
            $items[] = [
                'product' => $product,
                'quantity' => $item['quantity'],
                'unit_price' => $product->final_price,
                'line_total' => $lineTotal,
                'image_url' => $product->image_url ?? 'images/default.jpg',
            ];
    
            $total += $lineTotal;
        }
    
        // Passez bien $items et $total à la vue !
        return view('checkout.show', compact('items', 'total'));
    }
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
        return view('checkout.credit-card', compact('cart', 'total'));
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

        return view('checkout.show', compact('items', 'total'));
    }

    // Méthode show() pour rediriger vers showCardPaymentForm
<<<<<<< HEAD
    public function showCard()
=======
    public function showPayment()
>>>>>>> 72ce7b9ac310d96ec4ea9369d6828bc4501f18ed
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
   
    public function payment()
    {
        // Calcul du total si besoin
        $cart = session('cart', []);
        $total = 0;
        foreach ($cart as $productId => $item) {
            $product = \App\Models\Product::find($productId);
            if ($product) {
                $total += $product->final_price * $item['quantity'];
            }
        }
        return view('checkout.payment', compact('total'));
    }
<<<<<<< HEAD
}
=======

    // Ajouter un produit au panier
    public function store(Request $request)
    {
        $cart = session()->get('cart', []);

        print_r($cart);
        print_r($_REQUEST);

     return "SVP completer ce code CheckoutController@store";
       
    }
}
>>>>>>> 72ce7b9ac310d96ec4ea9369d6828bc4501f18ed
