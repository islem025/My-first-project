@extends('layout', ['pageTitle' => 'Paiement par carte'])

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md p-6">
        <h1 class="text-2xl font-bold text-center mb-6">Paiement sécurisé</h1>
        
        <div class="mb-8">
            <div class="flex justify-between mb-2">
            <span class="font-bold">{{ number_format($total, 3, '.', ' ') }} DT</span>

                <span class="font-bold">{{ sprintf('%.3f', $total) }} DT</span>
            </div>
        </div>

        <form id="payment-form" action="{{ route('checkout.complete') }}" method="POST">
            @csrf
            
            <div class="mb-6">
                <label for="card-number" class="block text-sm font-medium text-gray-700 mb-1">Numéro de carte</label>
                <input type="text" id="card-number" name="card_number" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-qyellow focus:border-qyellow"
                       placeholder="4242 4242 4242 4242" required>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <label for="card-expiry" class="block text-sm font-medium text-gray-700 mb-1">Date d'expiration</label>
                    <input type="text" id="card-expiry" name="card_expiry" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-qyellow focus:border-qyellow"
                           placeholder="MM/AA" required>
                </div>
                <div>
                    <label for="card-cvc" class="block text-sm font-medium text-gray-700 mb-1">Code CVC</label>
                    <input type="text" id="card-cvc" name="card_cvc" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-qyellow focus:border-qyellow"
                           placeholder="123" required>
                </div>
            </div>

            <div class="mb-6">
                <label for="card-name" class="block text-sm font-medium text-gray-700 mb-1">Nom sur la carte</label>
                <input type="text" id="card-name" name="card_name" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-qyellow focus:border-qyellow"
                       required>
            </div>

            <div class="flex items-center mb-6">
                <input type="checkbox" id="save-card" name="save_card" class="h-4 w-4 text-qyellow focus:ring-qyellow">
                <label for="save-card" class="ml-2 block text-sm text-gray-700">Enregistrer cette carte pour mes prochains achats</label>
            </div>

            <button type="submit" class="w-full bg-qyellow hover:bg-yellow-500 text-qblack font-bold py-3 px-4 rounded-md shadow-md transition duration-200">
                Payer maintenant
            </button>
        </form>

        <div class="mt-6 flex justify-center">
            <div class="flex items-center space-x-4">
                <img src="{{ asset('images/visa.png') }}" alt="Visa" class="h-8">
                <img src="{{ asset('images/mastercard.png') }}" alt="Mastercard" class="h-8">
                <img src="{{ asset('images/cb.png') }}" alt="CB" class="h-8">
            </div>
        </div>

        <div class="mt-6 text-center text-sm text-gray-500">
            <p>Vos données sont protégées par un chiffrement SSL 256 bits.</p>
            <p class="mt-2">Vous serez redirigé vers la page de confirmation après paiement.</p>
        </div>
    </div>
</div>
@endsection
