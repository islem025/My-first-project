@extends('layout', ['pageTitle' => 'Mon Panier'])

@section('content')
<div class="flex justify-center py-10 px-4">
    <div class="w-full max-w-5xl bg-white rounded shadow p-8">
        <h2 class="text-3xl font-bold mb-8 text-center">🛒 Mon Panier</h2>

        @if(count($items) > 0)
            <div class="overflow-x-auto rounded shadow">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100 border-b text-gray-700">
                            <th class="p-4">Produit</th>
                            <th class="p-4 text-center">Quantité</th>
                            <th class="p-4 text-right">Prix Unitaire</th>
                            <th class="p-4 text-right">Total</th>
                            <th class="p-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="cart-items">
                        @foreach($items as $key => $item)
                            <tr class="border-b hover:bg-gray-50" data-product-id="{{ $item['product']->id }}">
                                <td class="p-4 flex items-center gap-3">
                                    <img src="{{ asset('storage/' . $item['product']->image) }}" alt="{{ $item['product']->name }}" class="w-14 h-14 object-cover rounded">
                                    <span class="font-medium">{{ $item['product']->name }}</span>
                                </td>
                                <td class="p-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <input 
                                            type="number" 
                                            class="quantity-input w-16 border rounded px-2 py-1 text-center" 
                                            data-product-id="{{ $item['product']->id }}"
                                            value="{{ $item['quantity'] }}" 
                                            min="1"
                                        >
                                    </div>
                                </td>
                                <td class="p-4 text-right unit-price">
                                    {{ sprintf('%.3f', $item['unit_price']) }} TND
                                </td>
                                <td class="p-4 text-right line-total">
                                    {{ sprintf('%.3f', $item['line_total']) }} TND
                                </td>
                                <td class="p-4 text-center">
                                    <form action="{{ route('cart.remove', $item['product']->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">
                                            Supprimer
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col md:flex-row justify-between items-center mt-8 gap-4">
                <div class="text-xl font-semibold">
                    Total général : <span id="cart-total">{{ sprintf('%.3f', $total) }}</span> TND
                </div>
                <a href="{{ route('checkout.show') }}" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-3 rounded shadow text-center">
                    ✅ Commander
                </a>
            </div>
        @else
            <div class="text-center text-gray-500 text-lg mt-12">
                Votre panier est vide.
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.querySelectorAll('.quantity-input').forEach(input => {
        input.addEventListener('change', async function () {
            const productId = this.dataset.productId;
            const newQuantity = this.value;

            try {
                const response = await fetch(`/cart/${productId}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ quantity: newQuantity })
                });

                const data = await response.json();

                if (data.success) {
                    const row = document.querySelector(`tr[data-product-id="${productId}"]`);
                    row.querySelector('.line-total').textContent = `${parseFloat(data.line_total).toFixed(3)} TND`;
                    document.getElementById('cart-total').textContent = parseFloat(data.total).toFixed(3);
                } else {
                    alert('Erreur lors de la mise à jour');
                }
            } catch (error) {
                console.error('Erreur AJAX :', error);
                alert('Erreur réseau');
            }
        });
    });
</script>
@endsection
