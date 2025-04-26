@extends('layout', ['pageTitle' => 'Mon Panier'])

@section('content')
<div class="w-full pt-0 pb-0">
    <div class="cart-page-wrapper w-full bg-white pb-[60px]">
        <div class="w-full">
            <div class="page-title-wrapper bg-[#FFFAEF] w-full h-[173px] py-10">
                <div class="container-x mx-auto">
                    <div class="mb-5">
                        <div class="breadcrumb-wrapper font-400 text-[13px] text-qblack mb-[23px]">
                            <span>
                                <a href="/"><span class="mx-1 capitalize">home</span></a>
                                <span class="sperator">/</span>
                            </span>
                            <span>
                                <a href="{{ route('cart.show') }}"><span class="mx-1 capitalize">cart</span></a>
                                <span class="sperator">/</span>
                            </span>
                        </div>
                    </div>
                    <div class="flex justify-center">
                        <h1 class="text-3xl font-semibold text-qblack">Votre Panier</h1>
                    </div>
                </div>
            </div>
        </div>

        <div class="w-full mt-[23px]">
            <div class="container-x mx-auto">
<<<<<<< HEAD
                <div class="flex flex-col lg:flex-row gap-8">
                    <!-- Colonne droite - Panier -->
                    <div class="lg:w-2/3 w-full">
                        <div class="w-full mb-[30px]">
                            <div class="relative w-full overflow-x-auto border border-[#EDEDED] rounded-lg shadow-sm">
                                <table class="min-w-full border border-gray-200 bg-white">
                                    <thead>
                                        <tr>
                                            <th class="p-3 text-left">PRODUIT</th>
                                            <th class="p-3 text-left">NOM</th>
                                            <th class="p-3 text-center">PRIX</th>
                                            <th class="p-3 text-center">QUANTITÉ</th>
                                            <th class="p-3 text-center">TOTAL</th>
                                            <th class="p-3 text-center">ACTION</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-sm text-gray-700">
                                        @forelse($items as $item)
                                        <tr class="border-t hover:bg-gray-50 transition" data-item-id="{{ $item['product']->id }}">
                                            <!-- Image -->
                                            <td class="py-4 px-4">
                                                <img src="{{ $item['product']->image_url }}" alt="{{ $item['product']->name }}" class="w-16 h-16 object-cover border rounded" />
                                            </td>
                                            <!-- Nom et référence -->
                                            <td class="py-4 px-2">
                                                <div class="font-semibold">{{ $item['product']->name }}</div>
                                                <div class="text-gray-500 text-xs">{{ $item['product']->reference }}</div>
                                            </td>
                                            <!-- Prix unitaire -->
                                            <td class="py-4 text-center font-medium text-qblack">
                                                {{ number_format($item['unit_price'], 3, '.', ' ') }} DT
                                            </td>
                                            <!-- Quantité avec boutons -->
                                            <td class="py-4 text-center">
                                                <div class="flex items-center justify-center space-x-2">
                                                    <button class="quantity-btn decrement px-2 py-1 bg-gray-200 rounded text-qblack" data-item-id="{{ $item['product']->id }}">−</button>
                                                    <input type="number" class="quantity-update w-12 text-center border border-gray-300 rounded"
                                                        min="1" data-item-id="{{ $item['product']->id }}"
                                                        value="{{ $item['quantity'] }}">
                                                    <button class="quantity-btn increment px-2 py-1 bg-gray-200 rounded text-qblack" data-item-id="{{ $item['product']->id }}">+</button>
                                                </div>
                                            </td>
                                            <!-- Total ligne -->
                                            <td class="py-4 text-center line-total font-semibold text-qred">
                                                {{ number_format($item['line_total'], 3, '.', ' ') }} DT
                                            </td>
                                            <!-- Supprimer -->
                                            <td class="py-4 px-4 text-center">
                                                <button class="text-red-500 hover:text-red-700 text-sm remove-item"
                                                    data-item-id="{{ $item['product']->id }}">Supprimer</button>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="6" class="py-6 text-center text-gray-500">Votre panier est vide.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- Code promo -->
                        <div class="w-full">
                            <div class="discount-code w-full mb-5 h-[50px] flex">
                                <div class="flex-1 h-full">
                                    <div class="input-com w-full h-full">
                                        <div class="input-wrapper border border-qgray-border w-full h-full overflow-hidden relative">
                                            <input placeholder="Code promo"
                                                class="input-field placeholder:text-sm text-sm px-6 text-dark-gray w-full h-full font-normal bg-white focus:ring-0 focus:outline-none"
                                                type="text" />
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="w-[90px] h-[50px] bg-qyellow text-qblack font-semibold rounded ml-2 hover:bg-yellow-400 transition">Appliquer</button>
                            </div>
                        </div>
                        <!-- Récapitulatif -->
                        <div class="w-full mt-[30px]">
                            <div class="w-full border border-[#EDEDED] px-[30px] py-[26px] bg-gray-50 rounded-lg shadow">
                                <div class="sub-total mb-6">
                                    <div class="flex justify-between mb-6">
                                        <p class="text-[15px] font-medium text-qblack">Total</p>
                                        <p class="text-[15px] font-bold text-qred" id="cart-total">
                                            {{ sprintf('%.3f', $total) }} DT
                                        </p>
                                    </div>
                                    <div class="w-full h-[1px] bg-[#EDEDED]"></div>
                                </div>
                                <a href="{{ route('checkout.show') }}">
                                    <div class="w-full h-[50px] bg-qyellow text-qblack font-bold flex justify-center items-center rounded hover:bg-yellow-400 transition text-lg shadow-md">
                                        Passer la commande
                                    </div>
                                </a>
                                <div class="text-xs text-gray-500 mt-2 text-center">
                                    Livraison et retours gratuits. Paiement sécurisé.
                                </div>
                            </div>
                        </div>
                        <!-- Garanties -->
                        <div class="w-full mt-10">
                            <div class="flex items-center justify-center space-x-4">
                                <div class="flex items-center space-x-2">
                                    <svg class="text-green-500" width="18" height="18" fill="currentColor"><circle cx="9" cy="9" r="8" stroke="currentColor" stroke-width="2" fill="none"/><path d="M5 9l3 3 5-5" stroke="currentColor" stroke-width="2" fill="none"/></svg>
                                    <span class="text-sm text-green-700">Satisfait ou remboursé</span>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <svg class="text-blue-500" width="18" height="18" fill="currentColor"><circle cx="9" cy="9" r="8" stroke="currentColor" stroke-width="2" fill="none"/><path d="M6 10l2 2 4-4" stroke="currentColor" stroke-width="2" fill="none"/></svg>
                                    <span class="text-sm text-blue-700">Paiement sécurisé</span>
                                </div>
                            </div>
=======
                <div class="w-full mb-[30px]">
                    <div class="relative w-full overflow-x-auto border border-[#EDEDED] rounded-lg shadow-sm">
                        <table class="min-w-full border border-gray-200 bg-white">
                            <thead>
                                <tr class="bg-gray-100 text-xs font-semibold uppercase text-gray-700">
                                    <th class="py-3 px-4 text-left">Produit</th>
                                    <th class="py-3 px-4 text-center">Prix</th>
                                    <th class="py-3 px-4 text-center">Quantité</th>
                                    <th class="py-3 px-4 text-center">Total</th>
                                    <th class="py-3 px-4 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm text-gray-700">
                                @forelse($items as $item)
                                <tr class="border-t" data-item-id="{{ $item['product']->id }}">
                                    <td class="py-4 px-4">
                                        <div class="flex items-center space-x-4">
                                            <img src="{{ $item['product']->image_url }}"
                                                alt="{{ $item['product']->name }}"
                                                class="w-16 h-16 object-cover border rounded" />
                                            <div>
                                                <div class="font-semibold">{{ $item['product']->name }}</div>
                                                <div class="text-gray-500 text-xs">{{ $item['product']->reference }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 text-center font-medium text-qblack">
                                        {{ sprintf('%.3f', $item['unit_price']) }} DT
                                    </td>
                                    <td class="py-4 text-center">
                                        <div class="flex items-center justify-center space-x-2">
                                            <button class="quantity-btn decrement px-2 py-1 bg-gray-200 rounded text-qblack" data-item-id="{{ $item['product']->id }}">−</button>
                                            <input type="number" class="quantity-update w-12 text-center border border-gray-300 rounded"
                                                min="1" data-item-id="{{ $item['product']->id }}"
                                                value="{{ $item['quantity'] }}">
                                            <button class="quantity-btn increment px-2 py-1 bg-gray-200 rounded text-qblack" data-item-id="{{ $item['product']->id }}">+</button>
                                        </div>
                                    </td>
                                    <td class="py-4 text-center line-total font-semibold text-qred">
                                        {{ sprintf('%.3f', $item['line_total']) }} DT
                                    </td>
                                    <td class="py-4 px-4 text-right">
                                        <button class="text-red-500 hover:text-red-700 text-sm remove-item"
                                            data-item-id="{{ $item['product']->id }}">Supprimer</button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="py-6 text-center text-gray-500">Votre panier est vide.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="w-full sm:flex justify-between items-center mb-6">
                    <div class="discount-code sm:w-[270px] w-full mb-5 sm:mb-0 h-[50px] flex">
                       
                      
                    </div>
                    <div class="flex space-x-2.5 items-center">
                        <a href="{{ route('searchProduct') }}">
                            <div class="w-[220px] h-[50px] bg-[#F6F6F6] flex justify-center items-center rounded hover:bg-gray-200 transition">
                                <span class="text-sm font-semibold">Continuer mes achats</span>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="w-full mt-[30px] flex sm:justify-end">
                    <div class="sm:w-[370px] w-full border border-[#EDEDED] px-[30px] py-[26px] bg-gray-50 rounded-lg shadow">
                        <div class="sub-total mb-6">
                            <div class="flex justify-between mb-6">
                                <p class="text-[15px] font-medium text-qblack">Total</p>
                                <p class="text-[15px] font-bold text-qred" id="cart-total">
                                    {{ sprintf('%.3f', $total) }} DT
                                </p>
                            </div>
                            <div class="w-full h-[1px] bg-[#EDEDED]"></div>
                        </div>
                        <a href="{{ route('checkout.show') }}">
                            <div class="w-full h-[50px] bg-qyellow text-qblack font-bold flex justify-center items-center rounded hover:bg-yellow-400 transition text-lg shadow-md">
                                Passer la commande
                            </div>
                        </a>
                        <div class="text-xs text-gray-500 mt-2 text-center">
                            Livraison et retours gratuits. Paiement sécurisé.
                        </div>
                    </div>
                </div>

                <div class="w-full mt-10">
                    <div class="flex items-center justify-center space-x-4">
                        <div class="flex items-center space-x-2">
                            <svg class="text-green-500" width="18" height="18" fill="currentColor"><circle cx="9" cy="9" r="8" stroke="currentColor" stroke-width="2" fill="none"/><path d="M5 9l3 3 5-5" stroke="currentColor" stroke-width="2" fill="none"/></svg>
                            <span class="text-sm text-green-700">Satisfait ou remboursé</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <svg class="text-blue-500" width="18" height="18" fill="currentColor"><circle cx="9" cy="9" r="8" stroke="currentColor" stroke-width="2" fill="none"/><path d="M6 10l2 2 4-4" stroke="currentColor" stroke-width="2" fill="none"/></svg>
                            <span class="text-sm text-blue-700">Paiement sécurisé</span>
>>>>>>> 72ce7b9ac310d96ec4ea9369d6828bc4501f18ed
                        </div>
                    </div>
                    <!-- Colonne gauche (vide ou pour suggestions/infos) -->
                    <div class="lg:w-1/3 w-full"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Toast de feedback utilisateur -->
<div id="toast-message" class="fixed bottom-5 right-5 bg-qyellow text-qblack px-4 py-2 rounded shadow-lg hidden z-50"></div>
@endsection

@section('js')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Toast feedback
    function showToast(message, success = true) {
        $('#toast-message').removeClass('hidden').text(message)
            .css('background', success ? '#FFD600' : '#F87171')
            .css('color', success ? '#222' : '#fff');
        setTimeout(() => $('#toast-message').addClass('hidden'), 2500);
    }

    // +/− boutons pour quantité
    $(document).on('click', '.quantity-btn', function() {
        var input = $(this).siblings('.quantity-update');
        var current = parseInt(input.val());
        if ($(this).hasClass('increment')) {
            input.val(current + 1).trigger('change');
        } else if ($(this).hasClass('decrement') && current > 1) {
            input.val(current - 1).trigger('change');
        }
    });

    // Mise à jour quantité AJAX
    $(document).on('change', '.quantity-update', function() {
        var itemId = $(this).data('item-id');
        var quantity = $(this).val();
        if (quantity <= 0) return;
        $.ajax({
            url: '{{ route('cart.update') }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                product_id: itemId,
                quantity: quantity
            },
            success: function(response) {
                if (response.success) {
                    showToast(response.message, true);
                    $('#cart-total').text(response.total);
                    $("tr[data-item-id='" + itemId + "'] .line-total").text(response.line_total);
                    loadCart();
                } else {
                    showToast('Erreur lors de la mise à jour.', false);
                }
            },
            error: function() {
                showToast('Une erreur est survenue.', false);
            }
        });
    });

    // Suppression d'article (à compléter côté serveur)
    $(document).on('click', '.remove-item', function() {
        var itemId = $(this).data('item-id');
        showToast('Article supprimé du panier.', true);
        $("tr[data-item-id='" + itemId + "']").remove();
    });
});
</script>
@endsection
