<?php

namespace App\Http\Controllers;

class KonnectPayment
{
    private string $apiUrl;
    private string $apiKey;
    private string $walletId;


    /**
     * Brand	    Output	            Number	          Exp Date	CVC
     * ---------------------------------------------------------------
     * Visa	      Successful Payment	4509211111111119	12/26	    748
     * MasterCard	Successful Payment	5440212711111110	12/26	    665
     * MasterCard	Failed     Payment	5471251111111116	11/23   	858
     */


    public function __construct()
    {
     
   /*      $this->apiUrl = "https://api.konnect.network/api/v2";
        $this->walletId = "67d877aef56ecf72a394d4e8";
        $this->apiKey = "67d877abf56ecf72a394d4c8:IVRWDMj7Rxb0wrASxTU1b56fnJEQ6I";
 */
        $this->apiUrl = "https://api.sandbox.konnect.network/api/v2";
        $this->walletId = "67d8786f844b7ec46091b968";
        $this->apiKey = "67d8786b844b7ec46091b952:ufbsf5w7fx2nSyi3lxH3Q88xqv9vTq";
        
    }
 
    public function initPayment(array $data)
    {
        //var_dump($data['amount']);
        $payload = json_encode([
            "receiverWalletId" => $this->walletId,
            "token" => "TND",
            "amount" => $data['amount'],
            "type" => "immediate",
            "description" => $data['description'],
            "acceptedPaymentMethods" => ["wallet", "flouci", "bank_card", "e-DINAR"],
            "lifespan" => 20,
            "checkoutForm" => false,
            "addPaymentFeesToAmount" => false,
            "firstName" => $data['firstName'],
            "lastName" => $data['lastName'],
            "phoneNumber" => $data['phoneNumber'],
            "email" => $data['email'],
            "orderId" => $data['orderId'],
            "webhook" => $data['finalUrl'],
            "silentWebhook" => false,
            "theme" => "light",
        ]);


        $response = $this->fetch('/payments/init-payment', 'POST', $payload);
    
        if ($response && isset($response['success']) && $response['success'] == false) {
            return $response;
        }
        if ($response && isset($response['payUrl'])) {
            return [
                'ref' => $response['paymentRef'],
                'url' => $response['payUrl'],
            ];
        }
        // Récupérer les erreurs de l'API
        if (isset($response['errors']) && is_array($response['errors'])) {
            $errorCodes = array_map(fn($err) => $err['code'] ?? 'UNKNOWN_ERROR', $response['errors']);
            throw new \Exception("Erreur API Konnect : " . implode(', ', $errorCodes));
        }
        throw new \Exception("Erreur lors de l'initialisation du paiement.");
    }



    private function fetch(string $endpoint, string $method = 'GET', ?string $body = null)
    {
        $ch = curl_init($this->apiUrl . $endpoint);

        $headers = [
            "Content-Type: application/json",
            "x-api-key: " . $this->apiKey
        ];
        curl_setopt($ch, CURLOPT_TIMEOUT, 10); // Timeout en secondes
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5); // Timeout de connexion

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true); // Suivre les redirections
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Désactiver la vérification SSL (à éviter en production)

        if ($method === 'POST' && $body) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        }
        $response = curl_exec($ch);
        //dd($response);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        if ($error) {
            die("Erreur cURL : " . $error);
        }

        if ($httpCode !== 200) {
            return ['success' => false, 'message' => "Erreur API Konnect "];
        }

        return json_decode($response, true);
    }
}
