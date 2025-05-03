<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\LigneCommande;
use App\Models\Product;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Order;
use App\Models\OrderLine;

class CheckoutController extends Controller
{
    // Affiche la page de récapitulatif du panier
    public function show()
    {
        $cart = session('cart', []);
        $items = [];
        $total = 0;

        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if ($product) {
                $lineTotal = $item['quantity'] * $product->final_price;
                $items[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->final_price,
                    'line_total' => $lineTotal,
                ];
                $total += $lineTotal;
            }
        }

        return view('checkout.show', compact('items', 'total'));
    }

    // Affiche le formulaire de paiement (pour carte bancaire)
    public function showCardPaymentForm()
    {
        $cart = session('cart', []);
        $checkoutData = session('checkout_data', []);
        $total = 0;

        foreach ($cart as $item) {
            if (isset($item['price']) && isset($item['quantity'])) {
                $total += $item['price'] * $item['quantity'];
            }
        }

        return view('checkout.credit-card', compact('cart', 'total', 'checkoutData'));
    }

    // Traitement initial de la commande (formulaire principal)
    public function store(Request $request)
    {
        $messages = [
            'full_name.required' => 'Le nom complet est requis.',
            'address.required' => 'L\'adresse est requise.',
            'city.required' => 'La ville est requise.',
            'postal_code.required' => 'Le code postal est requis.',
            'phone.required' => 'Le numéro de téléphone est requis.',
            'payment.required' => 'Le mode de paiement est requis.',
            'payment.in' => 'Le mode de paiement sélectionné est invalide.',
        ];

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:255',
            'postal_code' => 'required|string|max:20',
            'phone' => 'required|string|max:20',
            'payment' => 'required|in:credit-card,cash',
        ], $messages);

      
  

        $cart = session('cart', []);
        $total = 0;

        $order = Order::create([
            'user_id' => auth()->id() ?? 1,
            'status' => 'pending',
            'total_amount' => 0,
            'shipping_address' => $request['address'],
            'payment_method' => $request['payment'],
            'full_name' => $request['full_name'],
            'city' => $request['city'],
            'phone' => $request['phone'],
        ]);

        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if ($product) {
                $lineTotal = $item['quantity'] * $product->final_price;
                OrderLine::create([
                    'order_id' => $order->id,
                    'product_name' => $product->name,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->final_price,
                    'total_price' => $lineTotal,
                    'product_id' => $product->id,
                ]);
                $total += $lineTotal;
            }
        }

        $order->update(['total_amount' => $total]);
      
        //Envoiyer vers paypal
        if ($request->payment === 'credit-card') {

            $Konnect=new PaymentController;
            return $Konnect->processKonnect($order);

            /* // URL sandbox de PayPal
            $paypalUrl = 'https://www.sandbox.paypal.com/cgi-bin/webscr';
        
            // Adresse e-mail du compte BUSINESS Sandbox PayPal (créez un compte business dans https://developer.paypal.com)
            $paypalBusinessEmail = 'sb-merchant@business.example.com'; // remplacez par un email valide de compte sandbox business
        
            // Données de test
            $orderId = uniqid(); // simulé
            $amount = $total; // montant de test
        
            // URLs de retour et d'annulation
            $returnUrl = route('orders.success', $order->id);
            $cancelUrl = route('orders.cancel', $order->id);
        
            // Construction des paramètres de paiement
            $queryParams = http_build_query([
                'cmd' => '_xclick',
                'business' => $paypalBusinessEmail,
                'item_name' => 'Commande  #' . $orderId,
                'amount' => $amount,
                'currency_code' => 'USD',
                //'currency_code' => 'TND', // Dinar Tunisien
                'return' => $returnUrl,
                'cancel_return' => $cancelUrl,
                'cbt' => 'Retourner sur TechXplore',
            ]);
        
            // Redirection vers PayPal
            return redirect()->away($paypalUrl . '?' . $queryParams); */
        }
        
      
        session()->forget('cart');

        return redirect()->route('orders.show', $order->id)->with('success', 'Votre commande a été passée avec succès!');
    }

    


}
