<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\LigneCommande;
use App\Models\Product;
use Illuminate\Http\Request;
use Carbon\Carbon; // N'oublie pas d'inclure Carbon
use App\Models\Order;
use App\Models\OrderLine;

class CheckoutController extends Controller
{
    // Afficher la page de récapitulatif du panier
    public function show()
    {
        $cart = session('cart', []);  // Récupérer le panier en session
        $items = [];
        $total = 0;

        // Calcul du total et préparation des articles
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

    // Afficher le formulaire de paiement
    public function showCardPaymentForm()
    {
        $cart = session()->get('cart', []);  // Récupérer le panier
        $total = 0;

        // Calcul du total du panier
        foreach ($cart as $item) {
            if (isset($item['price']) && isset($item['quantity'])) {
                $total += $item['price'] * $item['quantity'];
            }
        }

        return view('checkout.credit-card', compact('cart', 'total'));
    }

    // Compléter la commande avec les informations de paiement

    public function store(Request $request)
    {

        // Messages d'erreur personnalisés pour la validation
        $messages = [
            'full_name.required' => 'Le nom complet est requis.',
            'address.required' => 'L\'adresse est requise.',
            'city.required' => 'La ville est requise.',
            'postal_code.required' => 'Le code postal est requis.',
            'phone.required' => 'Le numéro de téléphone est requis.',
            'delivery.required' => 'Le mode de livraison est requis.',
            'payment.required' => 'Le mode de paiement est requis.',
            'payment.in' => 'Le mode de paiement sélectionné est invalide.',
        ];

        // Réexécuter la validation avec les messages personnalisés
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:255',
            'postal_code' => 'required|string|max:20',
            'phone' => 'required|string|max:20',
            'payment' => 'required|in:credit-card,cash',
        ], $messages);

        // 1. Créer la commande dans la base de données
        $order = Order::create([
            'user_id' => auth()->id()??1,
            'status' => 'pending',
            'total_amount' => 0, // sera mis à jour après
            'shipping_address' => $request->address,
            'payment_method' => $request->payment,
            'full_name' => $request->full_name,
            'city' => $request->city,
            'phone' => $request->phone,
        ]);

        // 2. Récupérer les articles du panier
        $cart = session('cart', []);
        $total = 0;

        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);

            if ($product) {
                $lineTotal = $item['quantity'] * $product->final_price;

                OrderLine::create([
                    'order_id' => $order->id, // bien mettre order_id
                    'product_name' => $product->name, // remplir product_name
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->final_price,
                    'total_price' => $lineTotal,
                    'product_id' => $product->id
                    
                ]);

                $total += $lineTotal;
            }
        }

        // 3. Mettre à jour le montant total
        $order->update([
            'total_amount' => $total,
        ]);

        // 4. Vider le panier
        session()->forget('cart');

        // 5. Redirection
        return redirect()->route('orders.show', $order->id)->with('success', 'Votre commande a été passée avec succès!');
    }

    // Afficher la page de confirmation après paiement
    public function confirmationCommande($orderId)
    {
        // Récupère la commande par son ID
        $order = Order::find($orderId);

        // Vérifie si la commande existe
        if (!$order) {
            // Gérer l'absence de commande, par exemple, rediriger vers une autre page
            return redirect()->route('home')->with('error', 'Commande non trouvée.');
        }

        // Passe la variable $order à la vue
        return view('checkout.confirmer-commande', compact('order'));
    }




    public function storecheck(Request $request)
    {
        // Vérifier si l'utilisateur est connecté
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Veuillez vous connecter pour passer une commande.');
        }

        // Déboguer pour s'assurer que l'utilisateur est bien connecté
        \Log::info('User ID: ' . auth()->id());  // Cette ligne enregistrera l'ID utilisateur dans le fichier de log

        // Validation des données du formulaire de commande
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:255',
            'postal_code' => 'required|string|max:20',
            'phone' => 'required|string|max:20',
            'delivery' => 'required|in:standard,express,pickup',
            'payment' => 'required|in:credit-card,cash',
        ]);

        // Créer la commande dans la base de données
        $commande = Commande::create([
            'user_id' => auth()->id(),  // Utilisateur connecté
            'total' => 0,
            'statut' => 'en_attente',
            'mode_paiement' => $request->payment,
            'adresse_livraison' => $request->address,
            'date_commande' => Carbon::now(),
            'date_livraison' => null,
        ]);

        // Code restant...
    }
}
