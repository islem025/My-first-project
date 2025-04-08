<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class HomeController extends Controller
{
    // Méthodes publiques (accessibles sans authentification)
    
    public function welcome()
    {
        $NewArrivals = Product::where('status_id', '=', 1)
            ->orderBy('id', 'DESC')
            ->limit(8)
            ->get();

        $TopSellingProducts = Product::where('status_id', '=', 1)
            ->limit(4)
            ->get();

        return view('welcome', compact('NewArrivals', 'TopSellingProducts'));
    }

    public function login()
    {
        return view('login');
    }

    public function inscription()
    {
        return view('inscription');
    }

    // Traitement de l'inscription, avec validation et protection de la création d'un client
    public function traitement_register(Request $request)
    {
        // Validation des données
        $validatedData = $request->validate([
            'fname' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email|max:255',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'country' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'postcode' => 'required|string|max:20',
        ]);

        // Création d'un nouveau client
        $client = Client::create([
            'first_name' => $validatedData['fname'],
            'last_name' => $validatedData['lname'],
            'email' => $validatedData['email'],
            'phone' => $validatedData['phone'],
            'password' => Hash::make($validatedData['password']),
            'country' => $validatedData['country'],
            'address' => $validatedData['address'],
            'city' => $validatedData['city'],
            'postcode' => $validatedData['postcode'],
        ]);

        // Connexion automatique du client
        Auth::login($client);  // This is the login method you need to use

        // Redirection après inscription et connexion
        return redirect('/')->with('success', 'Votre compte a été bien créé');
    }
}