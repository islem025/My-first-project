@extends('layout', ['pageTitle' => 'Confirmation de commande'])

@section('content')
    <div class="w-full pt-0 pb-0">
        <div class="confirmation-page-wrapper w-full bg-white pb-[60px]">
            <div class="w-full">
                <div class="page-title-wrapper bg-[#FFFAEF] w-full h-[173px] py-10">
                    <div class="container-x mx-auto">
                        <div class="mb-5">
                            <div class="breadcrumb-wrapper font-400 text-[13px] text-qblack mb-[23px]">
                                <span>
                                    <a href="{{ route('welcome') }}"><span class="mx-1 capitalize">accueil</span></a>
                                    <span class="sperator">/</span>
                                </span>
                                <span>
                                    <a href="{{ route('cart.index') }}"><span class="mx-1 capitalize">panier</span></a>
                                    <span class="sperator">/</span>
                                </span>
                                <span>
                                    <span class="mx-1 capitalize">confirmation</span>
                                </span>
                            </div>
                        </div>
                        <div class="flex justify-center">
                            <h1 class="text-3xl font-semibold text-qblack">Confirmation de commande</h1>
                        </div>
                    </div>
                </div>
            </div>

            <div class="w-full mt-[23px]">
                <div class="container-x mx-auto">
                    <div class="flex justify-center">
                        <div class="lg:w-2/3 w-full">
                            <div class="bg-white border border-[#EDEDED] rounded-lg p-8 shadow-sm mb-8">
                                <div class="text-center mb-8">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-green-500 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <h2 class="text-2xl font-semibold text-qblack mt-4">Merci pour votre commande!</h2>
                                    <p class="text-gray-600 mt-2">Votre commande #{{ $order->id }} a été passée avec succès.</p>
                                </div>

                                <div class="border-t border-gray-200 pt-6">
                                    <h3 class="text-lg font-medium text-qblack mb-4">Récapitulatif de la commande</h3>
                                    
                                    @if(isset($order))
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div>
                                                <h4 class="font-medium text-gray-700 mb-2">Informations de livraison</h4>
                                                <p class="text-gray-600">{{ $order->full_name }}</p>
                                                <p class="text-gray-600">{{ $order->address }}</p>
                                                <p class="text-gray-600">{{ $order->postal_code }} {{ $order->city }}</p>
                                                <p class="text-gray-600">{{ $order->phone }}</p>
                                            </div>

                                            <div>
                                                <h4 class="font-medium text-gray-700 mb-2">Méthodes</h4>
                                                <p class="text-gray-600">
                                                    <span class="font-medium">Livraison:</span> 
                                                    @if($order->delivery_method === 'standard')
                                                        Standard (3-5 jours)
                                                    @elseif($order->delivery_method === 'express')
                                                        Express (24h)
                                                    @else
                                                        Retrait en magasin
                                                    @endif
                                                </p>
                                                <p class="text-gray-600">
                                                    <span class="font-medium">Paiement:</span> 
                                                    @if($order->payment_method === 'credit-card')
                                                        Carte bancaire
                                                    @else
                                                        Paiement à la livraison
                                                    @endif
                                                </p>
                                            </div>
                                        </div>

                                        <div class="border-t border-gray-200 pt-6 mt-6">
                                            <h3 class="text-lg font-medium text-qblack mb-4">Détails de la commande</h3>
                                            
                                            <div class="overflow-x-auto">
                                                <table class="min-w-full divide-y divide-gray-200">
                                                    <thead class="bg-gray-50">
                                                        <tr>
                                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produit</th>
                                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prix</th>
                                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantité</th>
                                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="bg-white divide-y divide-gray-200">
                                                    @foreach(($order->items ?? []) as $item)
                                                        <tr>
                                                            <td class="px-6 py-4 whitespace-nowrap">
                                                                <div class="flex items-center">
                                                                    <div class="flex-shrink-0 h-10 w-10">
                                                                        <img class="h-10 w-10 rounded" src="{{ asset($item->product->image) }}" alt="{{ $item->product->name }}">
                                                                    </div>
                                                                    <div class="ml-4">
                                                                        <div class="text-sm font-medium text-gray-900">{{ $item->product->name }}</div>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ number_format($item->price, 3, ',', '.') }} DT</td>
                                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->quantity }}</td>
                                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ number_format($item->price * $item->quantity, 3, ',', '.') }} DT</td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>

                                            <div class="mt-6 border-t border-gray-200 pt-4">
                                                <div class="flex justify-between">
                                                    <span class="text-gray-600">Sous-total:</span>
                                                    <span class="text-gray-900 font-medium">{{ number_format($order->subtotal, 3, ',', '.') }} DT</span>
                                                </div>
                                                <div class="flex justify-between mt-2">
                                                    <span class="text-gray-600">Frais de livraison:</span>
                                                    <span class="text-gray-900 font-medium">{{ number_format($order->shipping_cost, 3, ',', '.') }} DT</span>
                                                </div>
                                                <div class="flex justify-between mt-2 text-lg">
                                                    <span class="text-gray-900 font-medium">Total:</span>
                                                    <span class="text-qyellow font-bold">{{ number_format($order->total, 3, ',', '.') }} DT</span>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <p class="text-red-500">Aucune commande trouvée.</p>
                                    @endif
                                </div>
                            </div>

                            <div class="text-center">
                                <p class="text-gray-600 mb-4">Un email de confirmation vous a été envoyé à {{ auth()->user()->email }}</p>
                                <a href="{{ route('welcome') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-qyellow hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-qyellow">
                                    Retour à l'accueil
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
