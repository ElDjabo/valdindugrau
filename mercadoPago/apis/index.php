<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Gerar Pagamento</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(45deg, #3498db, #e74c3c, #2ecc71, #f1c40f);
            background-size: 400% 400%;
            animation: gradient 15s linear infinite;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            overflow: hidden;
        }

        @keyframes gradient {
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

        .container {
            background-color: rgba(255, 255, 255, 0.8);
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
            text-align: center;
            padding: 20px;
            max-width: 400px;
            width: 90%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        h1 {
            font-size: 24px;
            margin-bottom: 20px;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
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
        }

        button:hover {
            background-color: #0056b3;
        }

        @media (max-width: 600px) {
            body {
                background-size: 800% 800%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Gerar Pagamento</h1>
        <input type="text" id="amount" placeholder="Digite o valor, exemplo: 10 para R$ 10,00">
        <button onclick="gerarPagamento()">Gerar Pagamento</button>
    </div>

    <script>
        function gerarPagamento() {
            const amount = document.getElementById('amount').value;
            const email = "abaracaiu@gmail.com";
            const fullName = "Higo Mesquita Gomes";
            const cpf = "90206290187";

            if (amount) {
                const paymentUrl = `create_payment.php?email=${email}&full_name=${fullName}&cpf=${cpf}&value=${amount}`;
                window.location.href = paymentUrl;
            } else {
                alert('Por favor, digite um valor válido.');
            }
        }
    </script>
</body>
</html>
