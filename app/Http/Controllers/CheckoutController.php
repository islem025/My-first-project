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

        if ($request->payment === 'credit-card') {
            session([
                'checkout_data' => $validated,
                'cart' => session('cart', []),
            ]);
            return redirect()->route('checkout.paypal');
        }

        return $this->finalizeOrder($validated);
    }

    // Finalise et enregistre la commande
    protected function finalizeOrder($data)
    {
        $cart = session('cart', []);
        $total = 0;

        $order = Order::create([
            'user_id' => auth()->id() ?? 1,
            'status' => 'pending',
            'total_amount' => 0,
            'shipping_address' => $data['address'],
            'payment_method' => $data['payment'],
            'full_name' => $data['full_name'],
            'city' => $data['city'],
            'phone' => $data['phone'],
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
        session()->forget('cart');
        session()->forget('checkout_data');

        return redirect()->route('orders.show', $order->id)->with('success', 'Votre commande a été passée avec succès!');
    }

    // Appelé depuis la page PayPal simulée après validation
    public function processCardPayment()
    {
        $checkoutData = session('checkout_data', []);
        if (empty($checkoutData)) {
            return redirect()->route('checkout.show')->with('error', 'Données de commande manquantes.');
        }

        return $this->finalizeOrder($checkoutData);
    }

    // Page de confirmation (si on passe par la méthode confirm)
    public function confirmationCommande($orderId)
    {
        $order = Order::with('items')->find($orderId);
        if (!$order) {
            return redirect()->route('orders.index')->with('error', 'Commande non trouvée.');
        }
    
        return view('checkout.confirmer-commande', compact('order'));
    }
    

    // Exemple ancien (non utilisé ici, sauf besoin futur)
    public function storecheck(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Veuillez vous connecter pour passer une commande.');
        }

        \Log::info('User ID: ' . auth()->id());

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:255',
            'postal_code' => 'required|string|max:20',
            'phone' => 'required|string|max:20',
            'delivery' => 'required|in:standard,express,pickup',
            'payment' => 'required|in:credit-card,cash',
        ]);

        $commande = Commande::create([
            'user_id' => auth()->id(),
            'total' => 0,
            'statut' => 'en_attente',
            'mode_paiement' => $request->payment,
            'adresse_livraison' => $request->address,
            'date_commande' => Carbon::now(),
            'date_livraison' => null,
        ]);

        // ... éventuellement lignes de commande ici
    }

    public function confirm(Request $request)
    {
        $order = Order::create([
            // À compléter
        ]);

        return view('confirmer-commande', ['order' => $order]);
    }
}
