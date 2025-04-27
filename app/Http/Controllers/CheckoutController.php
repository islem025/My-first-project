<?php
namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\LigneCommande;
use App\Models\Product;
use Illuminate\Http\Request;
use Carbon\Carbon; // N'oublie pas d'inclure Carbon
use App\Models\Order;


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

        // 1. Créer la commande dans la base de données
        $commande = Commande::create([
            'user_id' => auth()->id(),  // Utilisateur connecté
            'total' => 0,  // Le total sera mis à jour plus tard
            'statut' => 'en_attente',  // Statut initial
            'mode_paiement' => $request->payment,
            'adresse_livraison' => $request->address,
            'date_commande' => Carbon::now(),
            'date_livraison' => null,  // Peut être défini si nécessaire
        ]);

        // 2. Récupérer les articles du panier (stocké en session)
        $cart = session('cart', []);
        $total = 0;

        // Ajouter chaque article au tableau de lignes de commande
        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);

            if ($product) {
                // Calculer le total pour chaque ligne de commande
                $lineTotal = $item['quantity'] * $product->final_price;

                // Créer la ligne de commande
                LigneCommande::create([
                    'commande_id' => $commande->id,
                    'produit_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->final_price,
                    'line_total' => $lineTotal,
                ]);

                // Ajouter au total de la commande
                $total += $lineTotal;
            }
        }

        // 3. Mettre à jour le total de la commande
        $commande->total = $total;
        $commande->save();

        // 4. Vider le panier après la commande
        session()->forget('cart');

        // 5. Rediriger avec un message de succès
        return redirect()->route('home')->with('success', 'Votre commande a été passée avec succès!');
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
    
