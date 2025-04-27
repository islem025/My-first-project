<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    public function add(Request $request)
    {
        $cart = session()->get('cart', []);
        $product_id = $request->product_id;
        $quantity = $request->quantity;

        if (isset($cart[$product_id])) {
            $cart[$product_id]['quantity'] += $quantity;
        } else {
            $cart[$product_id] = [
                'quantity' => $quantity
            ];
        }

        session()->put('cart', $cart);
        return response()->json(['success' => true]);
    }

    public function remove(Request $request)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$request->product_id])) {
            unset($cart[$request->product_id]);
            session()->put('cart', $cart);
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false]);
    }

    public function items()
    {
        $cart = session()->get('cart', []);
        $cartItems = [];
        $total = 0;
        $count = 0;

        foreach ($cart as $product_id => $item) {
            $product = Product::find($product_id);
            if ($product) {
                $product->image = $product->image_url;
                $cartItems[] = [
                    'id' => $product_id,
                    'quantity' => $item['quantity'],
                    'product' => $product
                ];
                $total += $product->final_price * $item['quantity'];
                $count += $item['quantity'];
            }
        }

        return response()->json([
            'items' => $cartItems,
            'count' => $count,
            'total' => $total . ' DT'
        ]);
    }

    public function show()
    {
        $cart = session('cart', []);
        $items = [];
        $total = 0;

        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if (!$product) {
                continue;
            }

            $lineTotal = $item['quantity'] * $product->final_price;

            $items[] = [
                'product' => $product,
                'quantity' =>  $item['quantity'],
                'unit_price' => $product->final_price,
                'line_total' => $lineTotal,
                'image_url' => $product->image_url ?? 'images/default.jpg',
            ];

            $total += $lineTotal;
        }

        return view('cart.show', compact('items', 'total'));
    }

    public function update(Request $request)
    {
        $cart = session()->get('cart', []);
        $product_id = $request->product_id;
        $quantity = $request->quantity;

        if (isset($cart[$product_id])) {
            $cart[$product_id]['quantity'] = $quantity;
            session()->put('cart', $cart);

            $total = 0;
            foreach ($cart as $product_id => $item) {
                $total += $item['quantity'] * Product::find($product_id)->final_price;
            }

            $line_total = $cart[$product_id]['quantity'] * Product::find($product_id)->final_price;

            return response()->json([
                'success' => true,
                'message' => 'Quantité mise à jour avec succès.',
                'total' => $total . ' DT',
                'line_total' => sprintf('%.3f', $line_total) . ' DT'
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Produit non trouvé.']);
    }
}
