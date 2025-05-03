<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderLine;
use App\Models\Payment;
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

     public function cancel($id)
     {

          session()->forget('cart');
          // Fetch the order by ID
          $order = Order::with('orderLines')->where('id', $id)->first();

          // Check if the order exists
          if (!$order) {
               return response()->json(['message' => 'Order not found'], 404);
          }

          // Return the order details
            return view('orders.show', compact('order'))->with('message', 'Le paiement a été annulée.');
     }


     public function success($id)
     {

          session()->forget('cart');
          // Fetch the order by ID
          $order = Order::with('orderLines')->where('id', $id)->first();

          $order->payment_ref= $_REQUEST['payment_ref']??null;
          $order->status ='paid';
          $order->save();
          Payment::create([
               'order_id' => $order->id,
               'amount' => $order->total_amount,
         ]);

          // Check if the order exists
          if (!$order) {
               return response()->json(['message' => 'Order not found'], 404);
          }

          // Return the order details
          return view('orders.show', compact('order'))->with('message', 'Le paiement a été traitée avec succès.');
     }
}
