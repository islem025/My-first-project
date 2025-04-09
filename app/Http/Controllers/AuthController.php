<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{

    // Afficher le formulaire d'inscription
    public function profile()
    {
        return view('profile');  // Vérifie que la vue 'profile' existe
    }

    // Afficher le formulaire d'inscription
    public function showRegistrationForm()
    {
        return view('inscription');  // Vérifie que la vue 'register' existe
    }

    // Afficher le formulaire de connexion
    public function showLoginForm()
    {
        return view('login');  // Vérifie que la vue 'login' existe
    }

    // Gérer l'inscription
    public function register(Request $request)
    {
        // Validation des données d'inscription
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Créer un nouvel utilisateur
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        // Connecter l'utilisateur après inscription
        Auth::login($user);

        return redirect()->route('welcome');  // Rediriger après inscription réussie
    }

    // Gérer la connexion
    public function login(Request $request)
    {
        // Validation des données de connexion
        $request->validate([
            'email' => 'required|string|email|max:255',
            'password' => 'required|string',
        ]);

        // Essayer de connecter l'utilisateur
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            return redirect()->intended(route('welcome'));  // Rediriger après connexion réussie
        }

        return back()->withErrors(['email' => 'Les informations de connexion sont incorrectes.']);
    }

    // Gérer la déconnexion
    public function logout()
    {
        Auth::logout();  // Déconnecter l'utilisateur
        return redirect()->route('welcome');  // Rediriger vers la page d'accueil
    }
}
