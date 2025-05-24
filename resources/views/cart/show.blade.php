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
                            <tbody id="cart-table-body">
                                @forelse($items as $item)
                                <tr class="border-t" data-item-id="{{ $item['product']->id }}">
                                    <td class="py-4 px-4">
                                        <div class="flex items-center space-x-4">
                                            <img src="{{ $item['product']->image_url }}"
                                                alt="{{ $item['product']->name }}"
                                                class="w-16 h-16 object-cover border rounded" style="max-width: 250px;" />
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
                                        <button class="remove-item" data-item-id="{{ $item['product']->id }}">Supprimer</button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="py-6 text-center text-gray-500">Votre panier est vide.</td>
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
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Toast de feedback utilisateur -->
<div id="toast-message" class="fixed bottom-5 right-5 bg-qyellow text-qblack px-4 py-2 rounded shadow-lg hidden z-50"></div>
@endsection

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Toast feedback (optionnel, à adapter selon ta structure)
    function showToast(message, success = true) {
        $('#toast-message').removeClass('hidden').text(message)
            .css('background', success ? '#FFD600' : '#F87171')
            .css('color', success ? '#222' : '#fff');
        setTimeout(() => $('#toast-message').addClass('hidden'), 2500);
    }

    // +/− boutons pour quantité (optionnel, à adapter)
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


    // Suppression d'un produit du panier
    $(document).on('click', '.remove-item', function() {
        var itemId = $(this).data('item-id');
        $.ajax({
            url: '{{ route("cart.remove") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                product_id: itemId
            },
            success: function(response) {
                if (response.success) {
                    // Supprime la ligne du panier principal
                    $("tr[data-item-id='" + itemId + "']").remove();
                    // Met à jour le total si présent
                    if (response.total !== undefined) {
                        $('#cart-total').text(response.total);
                    }
                    // Recharge le mini panier et le compteur
                    loadMiniCart();
                    updateCartCounter(response.count);

                    // Si le panier est vide, affiche le message dans le tableau
                    if ($("#cart-table-body tr").length === 0) {
                        $("#cart-table-body").html(
                            '<tr><td colspan="5" class="py-6 text-center text-gray-500">Votre panier est vide.</td></tr>'
                        );
                    }
                } else {
                    alert('Erreur lors de la suppression.');
                }
            },
            error: function() {
                alert('Une erreur est survenue.');
            }
        });
    });

    // Met à jour le mini-panier
    function loadMiniCart() {
        fetch('{{ route("cart.items") }}')
            .then(response => response.json())
            .then(data => {
                // Met à jour la liste des produits dans .product-items
                let html = '';
                if (data.items && data.items.length > 0) {
                    data.items.forEach(item => {
                        html += `
                            <li class="w-full h-full flex">
                                <div class="flex space-x-[6px] justify-center items-center px-4 my-[20px]">
                                    <div class="w-[65px] h-full">
                                        <img src="${item.product.image}" class="w-full h-full object-contain"/>
                                    </div>
                                    <div class="flex-1 h-full flex flex-col justify-center">
                                        <p class="title mb-2 text-[13px] font-600 text-qblack leading-4 line-clamp-2 hover:text-blue-600">
                                            ${item.product.name}
                                        </p>
                                        <p class="price">
                                            <span class="offer-price text-qred font-600 text-[15px] ml-2">${item.product.final_price} DT</span>
                                        </p>
                                    </div>
                                </div>
                            </li>
                        `;
                    });
                } else {
                    html = '<li class="p-4 text-center text-gray-400">Votre panier est vide.</li>';
                }
                document.querySelector('.product-items').innerHTML = html;

                // Met à jour le sous-total
                const subtotalElement = document.querySelector('.product-actions .total-equation .text-qred');
                if (subtotalElement && data.total !== undefined) {
                    subtotalElement.textContent = data.total;
                }

                // Met à jour le compteur
                const cartCounters = document.querySelectorAll('.cart .rounded-full');
                cartCounters.forEach(counter => {
                    counter.textContent = data.count || 0;
                });
            });
    }

    // Met à jour le compteur du panier principal
    function updateCartCounter(count) {
        // Adapte le sélecteur selon ton code (ex : '.cart-count')
        $('.cart-count').text(count);
    }


});
</script>
