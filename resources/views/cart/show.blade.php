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
                        <h1 class="text-3xl font-semibold text-qblack">Votre Panier</h1>
                    </div>
                </div>
            </div>
        </div>

        <div class="w-full mt-[23px]">
            <div class="container-x mx-auto">
                <div class="flex flex-col lg:flex-row gap-8">
                    <!-- Formulaire supprimé : il n'y a plus que la fiche panier -->

                    <!-- Colonne droite - Panier -->
                    <div class="lg:w-1/2 w-full mx-auto">
                        <div class="w-full mb-[30px]">
                            <div class="relative w-full overflow-x-auto border border-[#EDEDED] rounded-lg shadow-sm">
                                <table class="min-w-full border border-gray-200 bg-white">
                                    <thead>
                                        <tr>
                                            <th>PRODUIT</th>
                                            <th>NOM</th>
                                            <th>PRIX</th>
                                            <th>QUANTITÉ</th>
                                            <th>TOTAL</th>
                                            <th>ACTION</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($items as $item)
                                        <tr class="border-b align-top" data-item-id="{{ $item['product']->id }}">
                                            <!-- Image -->
                                            <td class="p-4">
                                                <img src="{{ asset($item['product']->image_url ?? 'images/default.jpg') }}"
                                                     alt="{{ $item['product']->name }}"
                                                     class="w-16 h-16 object-cover border rounded" />
                                            </td>
                                            <!-- Nom -->
                                            <td class="p-4">
                                                {{ $item['product']->name ?? 'Nom inconnu' }}
                                            </td>
                                            <!-- Prix -->
                                            <td class="text-center p-4 align-middle">
                                                {{ number_format($item['unit_price'], 3, '.', ' ') }} DT
                                            </td>
                                            <!-- Quantité -->
                                            <td class="text-center p-4 align-middle">
                                                <div class="flex items-center justify-center space-x-2">
                                                    <button class="quantity-btn decrement px-2 py-1 bg-gray-200 rounded text-qblack" data-item-id="{{ $item['product']->id }}">−</button>
                                                    <input type="number" class="quantity-update w-12 text-center border border-gray-300 rounded"
                                                        min="1" data-item-id="{{ $item['product']->id }}"
                                                        value="{{ $item['quantity'] }}">
                                                    <button class="quantity-btn increment px-2 py-1 bg-gray-200 rounded text-qblack" data-item-id="{{ $item['product']->id }}">+</button>
                                                </div>
                                            </td>
                                            <!-- Total ligne -->
                                            <td class="text-center p-4 align-middle font-bold text-red-600">
                                                {{ number_format($item['line_total'], 3, '.', ' ') }} DT
                                            </td>
                                            <!-- Supprimer -->
                                            <td class="text-center p-4 align-middle">
                                                <form action="{{ route('checkout.remove') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="product_id" value="{{ $item['product']->id }}">
                                                    <button type="submit" class="text-red-500 hover:text-red-700 text-sm">Supprimer</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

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
                        </div>
                    </div>
                    <!-- Fin colonne droite -->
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
