<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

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


    public function items()
    {
        // Get cart from session
        $cart = session()->get('cart', []);

        $cartItems = [];
        $total = 0;
        $count = 0;

        // Get product details for each cart item
        foreach ($cart as $product_id => $item) {
            $product = Product::find($product_id);
            $product->final_price = $product->final_price;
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

    public function remove(Request $request)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$request->item_id])) {
            unset($cart[$request->item_id]);
            session()->put('cart', $cart);
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false]);
    }


    public function show()
    {
        $cart = session('cart', []);

        $items = [];
        $total = 0;

        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if (!$product) {
                continue; // ignore les produits supprimés de la BDD
            }

            $lineTotal = $item['quantity'] * $product->final_price;

            $items[] = [
                'product' => $product,
                'quantity' =>  $item['quantity'],
                'unit_price' => $product->final_price,
                'line_total' => $lineTotal,
            ];

            $total += $lineTotal;
        }

        return view('cart.show', compact('items', 'total'));
    }
}
