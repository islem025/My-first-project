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
                                    <a href="index.html"><span class="mx-1 capitalize">home</span></a>
                                    <span class="sperator">/</span>
                                </span>
                                <span>
                                    <a href="cart.html"><span class="mx-1 capitalize">cart</span></a>
                                    <span class="sperator">/</span>
                                </span>
                            </div>
                        </div>
                        <div class="flex justify-center">
                            <h1 class="text-3xl font-semibold text-qblack">Votre Commande</h1>
                        </div>
                    </div>
                </div>
            </div>

            <div class="w-full mt-[23px]">
                <div class="container-x mx-auto">
                    <form method="POST" action="{{ route('checkout.store') }}">
                        @csrf
                    <div class="flex flex-col lg:flex-row gap-8">
                        <!-- Colonne gauche - Informations de livraison -->
                        <div class="lg:w-1/2 w-full">
                            <div class="bg-white border border-[#EDEDED] rounded-lg p-6 shadow-sm">
                                <h2 class="text-xl font-semibold mb-4 text-qblack">Informations de livraison</h2>

                                <div class="mb-6">
                                    <h3 class="text-lg font-medium mb-3">Adresse de livraison</h3>
                                    <div class="space-y-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Nom complet</label>
                                            <input name="full_name" type="text"
                                                class="w-full px-4 py-2 border border-gray-300 rounded focus:ring-qyellow focus:border-qyellow">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Adresse</label>
                                            <input name="address" type="text"
                                                class="w-full px-4 py-2 border border-gray-300 rounded focus:ring-qyellow focus:border-qyellow">
                                        </div>
                                        <div class="grid grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Ville</label>
                                                <input name="city" type="text"
                                                    class="w-full px-4 py-2 border border-gray-300 rounded focus:ring-qyellow focus:border-qyellow">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Code
                                                    postal</label>
                                                <input name="postal_code" type="text"
                                                    class="w-full px-4 py-2 border border-gray-300 rounded focus:ring-qyellow focus:border-qyellow">
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                                            <input name="phone" type="tel"
                                                class="w-full px-4 py-2 border border-gray-300 rounded focus:ring-qyellow focus:border-qyellow">
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-6">
                                    <h3 class="text-lg font-medium mb-3">Méthode de livraison</h3>
                                    <div class="space-y-3">
                                        <div class="flex items-center">
                                            <input type="radio" name="delivery" value="standard" id="standard"
                                                class="h-4 w-4 text-qyellow focus:ring-qyellow">
                                            <label for="standard" class="ml-2 block text-sm text-gray-700">Livraison
                                                standard (3-5 jours) - 7.000 DT</label>
                                        </div>
                                        <div class="flex items-center">
                                            <input type="radio" name="delivery" value="express" id="express"
                                                class="h-4 w-4 text-qyellow focus:ring-qyellow">
                                            <label for="express" class="ml-2 block text-sm text-gray-700">Livraison express
                                                (24h) - 12.000 DT</label>
                                        </div>
                                        <div class="flex items-center">
                                            <input type="radio" name="delivery" value="pickup" id="pickup"
                                                class="h-4 w-4 text-qyellow focus:ring-qyellow">
                                            <label for="pickup" class="ml-2 block text-sm text-gray-700">Retrait en
                                                magasin - Gratuit</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-6">
                                    <h3 class="text-lg font-medium mb-3">Méthode de paiement</h3>
                                    <div class="space-y-3">
                                        <div class="flex items-center">
                                            <input type="radio" name="payment" value="credit-card" id="credit-card"
                                                class="h-4 w-4 text-qyellow focus:ring-qyellow">
                                            <label for="credit-card" class="ml-2 block text-sm text-gray-700">Carte
                                                bancaire</label>
                                        </div>
                                        <div class="flex items-center">
                                            <input type="radio" name="payment" value="cash" id="cash"
                                                class="h-4 w-4 text-qyellow focus:ring-qyellow">
                                            <label for="cash" class="ml-2 block text-sm text-gray-700">Paiement à la
                                                livraison</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center space-x-2.5 mt-8">
                                    <a href="{{ route('searchProduct') }}">
                                        <div
                                            class="w-full h-[50px] bg-[#F6F6F6] flex justify-center items-center rounded hover:bg-gray-200 transition">
                                            <span class="text-sm font-semibold">Continuer mes achats</span>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Colonne droite - Panier -->
                        <div class="lg:w-1/2 w-full">
                            <div class="w-full mb-[30px]">
                                <div class="relative w-full overflow-x-auto border border-[#EDEDED] rounded-lg shadow-sm">
                                    <h2 class="text-xl font-semibold mb-4 text-qblack">Contenu de cotre commande</h2>
                                    <table class="min-w-full border border-gray-200 bg-white">
                                        <thead>
                                            <tr class="bg-gray-100 text-xs font-semibold uppercase text-gray-700">
                                                <th class="py-3 px-4 text-left">Produit</th>
                                                <th class="py-3 px-4 text-center">Prix</th>
                                                <th class="py-3 px-4 text-center">Quantité</th>
                                                <th class="py-3 px-4 text-center">Total</th>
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
                                                                <div class="font-semibold">{{ $item['product']->name }}
                                                                </div>
                                                                <div class="text-gray-500 text-xs">
                                                                    {{ $item['product']->reference }}</div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="py-4 text-center font-medium text-qblack">
                                                        {{ sprintf('%.3f', $item['unit_price']) }} DT
                                                    </td>
                                                    <td class="py-4 text-center">
                                                        <div class="flex items-center justify-center space-x-2">
                                                            {{ $item['quantity'] }}
                                                        </div>
                                                    </td>
                                                    <td class="py-4 text-center line-total font-semibold text-qred">
                                                        {{ sprintf('%.3f', $item['line_total']) }} DT
                                                    </td>

                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7" class="py-6 text-center text-gray-500">Votre panier
                                                        est vide.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="w-full">
                                <div class="discount-code w-full mb-5 h-[50px] flex">
                                    <div class="flex-1 h-full">
                                        <div class="input-com w-full h-full">
                                            <div
                                                class="input-wrapper border border-qgray-border w-full h-full overflow-hidden relative">
                                                <input placeholder="Code promo"
                                                    class="input-field placeholder:text-sm text-sm px-6 text-dark-gray w-full h-full font-normal bg-white focus:ring-0 focus:outline-none"
                                                    type="text" />
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button"
                                        class="w-[90px] h-[50px] bg-qyellow text-qblack font-semibold rounded ml-2 hover:bg-yellow-400 transition">Appliquer</button>
                                </div>
                            </div>

                            <div class="w-full mt-[30px]">
                                <div
                                    class="w-full border border-[#EDEDED] px-[30px] py-[26px] bg-gray-50 rounded-lg shadow">
                                    <div class="sub-total mb-6">
                                        <div class="flex justify-between mb-6">
                                            <p class="text-[15px] font-medium text-qblack">Total</p>
                                            <p class="text-[15px] font-bold text-qred" id="cart-total">
                                                {{ sprintf('%.3f', $total) }} DT
                                            </p>
                                        </div>
                                        <div class="w-full h-[1px] bg-[#EDEDED]"></div>
                                    </div>

                                        <button type="submit"
                                            class="w-full h-[50px] bg-qyellow text-qblack font-bold flex justify-center items-center rounded hover:bg-yellow-400 transition text-lg shadow-md">
                                            Finaliser la commande
                                        </button>
                                    </a>
                                    <div class="text-xs text-gray-500 mt-2 text-center">
                                        Livraison et retours gratuits. Paiement sécurisé.
                                    </div>
                                </div>
                            </div>

                            <div class="w-full mt-10">
                                <div class="flex items-center justify-center space-x-4">
                                    <div class="flex items-center space-x-2">
                                        <svg class="text-green-500" width="18" height="18" fill="currentColor">
                                            <circle cx="9" cy="9" r="8" stroke="currentColor"
                                                stroke-width="2" fill="none" />
                                            <path d="M5 9l3 3 5-5" stroke="currentColor" stroke-width="2"
                                                fill="none" />
                                        </svg>
                                        <span class="text-sm text-green-700">Satisfait ou remboursé</span>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <svg class="text-blue-500" width="18" height="18" fill="currentColor">
                                            <circle cx="9" cy="9" r="8" stroke="currentColor"
                                                stroke-width="2" fill="none" />
                                            <path d="M6 10l2 2 4-4" stroke="currentColor" stroke-width="2"
                                                fill="none" />
                                        </svg>
                                        <span class="text-sm text-blue-700">Paiement sécurisé</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast de feedback utilisateur -->
    <div id="toast-message" class="fixed bottom-5 right-5 bg-qyellow text-qblack px-4 py-2 rounded shadow-lg hidden z-50">
    </div>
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
            $(document).ready(function() {
                // Ton ancien code...

                // Quand on choisit un mode de paiement
                $("input[name='payment']").on('change', function() {
                    if ($('#credit-card').is(':checked')) {
                        window.location.href =
                        '{{ route('payment.show') }}'; // redirection directe vers checkout
                    }
                });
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
                            $("tr[data-item-id='" + itemId + "'] .line-total").text(response
                                .line_total);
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

