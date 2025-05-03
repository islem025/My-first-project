<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Models\Order; // N'oublie pas d'importer le modèle Order

class ProfileController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            $orders = Order::where('user_id', Auth::id())->latest()->take(10)->get();
             
            return view('profile', compact('orders'));
        } else {
            return redirect()->route('login');
        }
    }

    public function edit()
    {
        return view('profile');
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'sexe' => ['required', 'in:Homme,Femme'],
            'current_password' => ['nullable', 'required_with:password'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        if ($request->filled('password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Mot de passe actuel incorrect'])->withInput();
            }
            $user->password = bcrypt($request->password);
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->sexe = $validated['sexe'];
        $user->save();

        return back()->with('success', 'Profil mis à jour avec succès.');
    }
}

