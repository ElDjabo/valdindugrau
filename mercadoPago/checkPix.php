<?php

$access_token = $_GET['accessToken'] ?? null; // Preferível pegar de forma segura, não via GET
$payment_id = $_GET['payment_id'] ?? null;

// Use o access_token real aqui ou obtenha de forma segura
$access_token_real = "APP_USR-5396033509856931-082117-f10ae829a117bc56c8d288ef55de233b-629351454"; // SEU NOVO ACCESS TOKEN

if($access_token === null || $access_token !== $access_token_real){ // Verifica se o token passado corresponde ao real
    $result = [
        "message" => "Erro de autenticação ou credencial de produção inválida."
    ];
    header('Content-Type: application/json');
    die(json_encode($result));    
}

if($payment_id === null){
    $result = [
        "message" => "ID do Pagamento não informado."
    ];
    header('Content-Type: application/json');
    die(json_encode($result));    
}

class MercadoPagoCheckPayment {
    private $access_token;

    public function __construct($access_token = "") {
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

// A verificação via GET['payment_id'] é a parte da URL de chamada
if (isset($_GET['payment_id'])) {
    $api = new MercadoPagoCheckPayment($access_token_real); // Usar o token real

    $paymentInfo = $api->checkPayment($payment_id);
    
    // Verifica o status do pagamento
    if (isset($paymentInfo['status'])) {
        if ($paymentInfo['status'] == 'approved') {
            $result = [
                "message" => "Pago",
                "status" => "approved" // Adicionar status para facilitar no JS
            ];
            header('Content-Type: application/json');
            die(json_encode($result));
            
        } elseif ($paymentInfo['status'] == 'pending') {
            $result = [
                "message" => "Pagamento Pendente",
                "status" => "pending"
            ];
            header('Content-Type: application/json');
            die(json_encode($result));
            
        } else {
            $result = [
                "message" => "Status desconhecido: " . ($paymentInfo['message'] ?? "Ocorreu algum erro desconhecido neste pagamento."),
                "status" => $paymentInfo['status'] ?? "unknown"
            ];
            header('Content-Type: application/json');
            die(json_encode($result));
        }
    } else {
        $result = [
            "message" => "O status do pagamento não está disponível ou ID inválido.",
            "status" => "error"
        ];
        header('Content-Type: application/json');
        die(json_encode($result));
    }
}
?>