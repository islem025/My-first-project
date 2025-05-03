<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function processKonnect(Order $order)
    {
        // Vérifier si l'ordre a un statut valide pour le paiement
        $konnectPayment = new KonnectPayment();
        $order_id = $order->id;
   
        $finalUrl = route('orders.success', $order->id);
        $orderLink = route('orders.cancel', $order->id);
    

        $result = $konnectPayment->initPayment([
            'amount' =>  intval($order->total_amount * 1000),
            'description' => 'Achat en ligne TUNICARD.COM',
            'firstName' => auth()->user()->name,
            'lastName' => '',
            'phoneNumber' => '',
            'email' => auth()->user()->email,
            'orderId' => $order_id,
            'finalUrl' => $finalUrl,
        ]);

     
        if ($result && isset($result['ref']) && isset($result['url'])) {
            $konnectPaymentLink = $result['url'];
            //$order->payment_ref= $result['ref'];
            $order->save();
            return redirect($konnectPaymentLink);
            return view('payment.redirect', ['redirectUrl' => $konnectPaymentLink]);
         } else {
            return redirect()->route('orders.show', $order->id)
                ->with('error', 'Le paiement a échoué.');
        }
    }


 
    // Méthode de callback après le paiement (URL de retour)
    public function paymentCallback(Request $request)
    {
        if (isset($request->orderId) 
        
       // && isset($request->payment_ref)
        
        ) {

           
            $orderId = $request->orderId ?? null; // Exemples : 'success' ou 'failed'
            //$ref = $request->payment_ref ?? null; // Exemples : 'success' ou 'failed'
            $order = Order::where('id', $orderId)
           // ->where('payment_ref', $ref)
            ->first();
     
            if ($order) {
                // Créer un enregistrement de paiement avec statut "succès"
                Payment::create([
                    'order_id' => $order->id,
                    'amount' => $order->total_amount, 
              ]);
                $order->save();
                // Rediriger vers la page de détails avec un message de succès
                return redirect()->route('orders.show', $order->id)
                    ->with('success', 'Le paiement a été effectué avec succès.');
            } else {
                return redirect()->route('home');
            }
        } else {
            // En cas d'échec du paiement
            return redirect()->route('home');
        }
    }
}
