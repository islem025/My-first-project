<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderLine;
use Illuminate\Http\Request;

class OrderController extends Controller
{
public function show($id)
{
     // Fetch the order by ID
     $order = Order::with('orderLines')->where('id', $id)->first();

     // Check if the order exists
     if (!$order) {
          return response()->json(['message' => 'Order not found'], 404);
     }
 
     // Return the order details
    return view('orders.show', compact('order'));
}
}
