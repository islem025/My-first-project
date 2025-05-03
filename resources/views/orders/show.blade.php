@extends('layout', ['pageTitle' => 'Détail de la Commande'])

@section('content')
<div class="container-x mx-auto py-10">
    <h1 class="text-2xl font-bold mb-6">Commande #{{ $order->id }}</h1>
    {{$order->payment_method_txt}}
    <div class="text-right mb-6">
        <p class="text-lg font-semibold">État de la commande : {!! $order->payment_status !!}</p>
    </div>
    @if (session('message'))
        <div class="mb-6">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('message') }}</span>
            </div>
        </div>
    @endif

 
    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-xl font-semibold mb-4">Détails de la commande</h2>

        <div class="overflow-x-auto">
            <table class="min-w-full table-auto">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-2 text-left">Produit</th>
                        <th class="px-4 py-2 text-left">Prix Unitaire</th>
                        <th class="px-4 py-2 text-left">Quantité</th>
                        <th class="px-4 py-2 text-left">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->orderLines as $line)
                        <tr class="border-b">
                            <td class="px-4 py-4 flex items-center space-x-3">
                                     <img src="{{ $line->product->image_url }}" alt="{{ $line->product->name }}" class="w-16 h-16 object-cover rounded"  style="width:120px;"/>
                                 <div>
                                    <p class="font-medium">{{ $line->product_name ?? 'Produit supprimé' }}</p>
                                    <p class="text-sm text-gray-500">SKU: {{ $line->product->sku ?? '-' }}</p>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                {{ number_format($line->unit_price, 2) }} DT
                            </td>
                            <td class="px-4 py-4">
                                {{ $line->quantity }}
                            </td>
                            <td class="px-4 py-4 font-semibold">
                                {{ number_format($line->unit_price * $line->quantity, 2) }} DT
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="text-right mt-6">
            <p class="text-lg font-bold">Total Commande : {{ number_format($order->total_amount, 2) }} DT</p>
        </div>
    </div>
</div>
@endsection
