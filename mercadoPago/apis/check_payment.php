<?php
class MercadoPagoCheckPayment {
    private $access_token;

    public function __construct($access_token = "APP_USR-5074857900353649-061722-9fa9486c08d0ad782378a94cb6310648-201409592") {
        $this->access_token = $access_token;
    }

    public function checkPayment($payment_id) {
        $ch = curl_init("https://api.mercadopago.com/v1/payments/{$payment_id}");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ["Authorization: Bearer " . $this->access_token]);

        $response = curl_exec($ch);
        curl_close($ch);

        $paymentInfo = json_decode($response, true);

        return $paymentInfo;
    }
}

if (isset($_GET['payment_id'])) {
    $payment_id = $_GET['payment_id'];
    $api = new MercadoPagoCheckPayment("APP_USR-5074857900353649-061722-9fa9486c08d0ad782378a94cb6310648-201409592");

    $paymentInfo = $api->checkPayment($payment_id);
    
    if (isset($paymentInfo['status'])) {
        if ($paymentInfo['status'] == 'approved') {
            echo "PAGO";
        } elseif ($paymentInfo['status'] == 'pending') {
            echo "PENDENTE";
        } else {
            echo "Status desconhecido: " . $paymentInfo['status'];
        }
    } else {
        echo "Status de pagamento não disponível.";
    }
}
?>
