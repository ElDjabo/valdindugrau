<?php
class MercadoPagoCreatePayment {
    private $access_token;

    public function __construct($access_token = "APP_USR-5617483000637904-111017-23ddd54528ac3fe4ea0ba8a38a33dc0c-1543253327") {
        $this->access_token = $access_token;
    }

    public function createPayment($value, $email, $full_name, $cpf, $time = 10) {
        $expire = $this->expire_date_mp($time);
        list($first_name, $last_name) = $this->names($full_name);

        $data = [
            "transaction_amount" => (float)$value,
            "description" => "saldo",
            "payment_method_id" => "pix",
            "payer" => [
                "email" => $email,
                "identification" => ["type" => "CPF", "number" => $cpf],
                "address" => []
            ],
            "date_of_expiration" => $expire
        ];

        $ch = curl_init("https://api.mercadopago.com/v1/payments");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ["Authorization: Bearer " . $this->access_token, "Content-Type: application/json"]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        $response = curl_exec($ch);
        curl_close($ch);

        $rjson = json_decode($response, true);

        return $rjson;
    }

    private function names($nms) {
        $nms = explode(" ", $nms);
        $first_name = "";
        $last_name = "";

        if (count($nms) > 1 && count($nms) == 2) {
            $first_name = $nms[0];
            $last_name = $nms[1];
        } elseif (count($nms) > 1 && count($nms) == 3) {
            $first_name = $nms[0];
            $last_name = implode(" ", array_slice($nms, 1));
        } elseif (count($nms) > 1 && count($nms) > 3) {
            $first_name = implode(" ", array_slice($nms, 0, 2));
            $last_name = implode(" ", array_slice($nms, 2));
        }

        return [$first_name, $last_name];
    }

    private function expire_date_mp($time) {
        $sum_time = new DateInterval('PT' . $time . 'M');
        $max_time = (new DateTime())->add($sum_time)->format('Y-m-d\TH:i:s.uP');
        $expire = substr($max_time, 0, 23) . substr($max_time, 26);
        return $expire;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagamento via Pix</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(45deg, #ff6b6b, #ffe66d, #8bc34a, #06bee1);
            background-size: 400% 400%;
            animation: gradientAnimation 10s linear infinite;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            margin-top: 50px;
            background-color: rgba(255, 255, 255, 0.8);
            padding: 20px;
            border-radius: 10px;
        }

        h2 {
            font-size: 24px;
            text-align: center;
            margin-bottom: 20px;
        }

        .payment-info {
            text-align: center;
        }

        .qr-code {
            max-width: 100%;
            height: auto;
            display: block;
            margin: 0 auto;
        }

        input[type="text"] {
            width: 100%;
            text-align: center;
            margin: 20px 0;
            padding: 10px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 16px;
        }

        button {
            background-color: #007bff;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            display: block;
            margin: 0 auto;
        }

        button:hover {
            background-color: #0056b3;
        }

        .qr-code {
            max-width: 100%;
            height: auto;
            display: block;
            margin: 0 auto;
        }

        @media screen and (min-width: 768px) {
            .qr-code-desktop {
                max-width: 200px;
                height: auto;
            }
        }

        @keyframes gradientAnimation {
            0% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
            100% {
                background-position: 0% 50%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Pagamento via Pix</h2>
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $api = new MercadoPagoCreatePayment("APP_USR-5074857900353649-061722-9fa9486c08d0ad782378a94cb6310648-201409592");

            $value = $_GET['value'];
            $email = $_GET['email'];
            $full_name = $_GET['full_name'];
            $cpf = $_GET['cpf'];

            $paymentInfo = $api->createPayment($value, $email, $full_name, $cpf);

            echo '<div class="payment-info">Valor a pagar: R$ ' . number_format($value, 2, ',', '.') . '</div>';
            echo '<div class="payment-info">ID da Transação: ' . $paymentInfo["id"] . '</div>';
            echo '<img src="data:image/png;base64,' . $paymentInfo["point_of_interaction"]["transaction_data"]["qr_code_base64"] . '" alt="QR Code do Pix" class="qr-code qr-code-desktop">';
            echo '<input type="text" value="' . $paymentInfo["point_of_interaction"]["transaction_data"]["qr_code"] . '" readonly>';
            echo '<div class="payment-info">Você tem 10 minutos para realizar o pagamento. Após esse tempo, o pagamento será cancelado automaticamente.</div><br>';
            echo '<button onclick="checkPaymentStatus(\'' . $paymentInfo["id"] . '\')">Fiz o pagamento</button>';
        }
        ?>

        <script>
            function checkPaymentStatus(paymentId) {
                var xhr = new XMLHttpRequest();
                xhr.open('GET', 'check_payment.php?payment_id=' + paymentId, true);
                xhr.onreadystatechange = function () {
                    if (xhr.readyState === 4 && xhr.status === 200) {
                        var status = xhr.responseText;
                        if (status === 'PAGO') {
                            alert('Pagamento realizado com sucesso!');
                        } else if (status === 'PENDENTE') {
                            alert('Aguardando o pagamento!');
                        } else {
                            alert('Status desconhecido: ' + status);
                        }
                    }
                };
                xhr.send();
            }
        </script>
    </div>
</body>
</html>
