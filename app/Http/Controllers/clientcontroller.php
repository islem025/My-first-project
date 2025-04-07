<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use Illuminate\Support\Facades\Hash;

class ClientController extends Controller
{
    public function form_register()
    {
        return view('register');
    }
    
    public function traitement_register(Request $request)
    {
        $validatedData = $request->validate([
            'fname' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'email' => 'required|email|unique:clients|max:255',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'country' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'zip' => 'required|string|max:20',
        ]);
    
        $client = Client::create([
            'first_name' => $validatedData['fname'],
            'last_name' => $validatedData['lname'],
            'email' => $validatedData['email'],
            'phone' => $validatedData['phone'],
            'password' => Hash::make($validatedData['password']),
            'country' => $validatedData['country'],
            'address' => $validatedData['address'],
            'city' => $validatedData['city'],
            'zip_code' => $validatedData['zip']
        ]);
    
        auth()->login($client);
        
        return redirect('/')->with('success', 'Votre compte a été bien créé');
    }
}