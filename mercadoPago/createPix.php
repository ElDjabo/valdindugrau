<?php
session_start();
require_once "../config.php";
header('Content-Type: application/json');

// --- VERIFICAÇÕES INICIAIS ---
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    echo json_encode(["success" => false, "message" => "Utilizador não autenticado."]);
    exit;
}

$user_id = $_SESSION['id'];
$type = $_GET['type'] ?? null;
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($type !== 'plan' || !$id) {
    echo json_encode(["success" => false, "message" => "Tipo de compra inválido ou ID do plano em falta."]);
    exit;
}

$user_stmt = $conexao->prepare("SELECT nome, username FROM usuarios WHERE id = ?");
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_data = $user_stmt->get_result()->fetch_assoc();
$user_stmt->close();

if (!$user_data) {
    echo json_encode(["success" => false, "message" => "Dados de utilizador não encontrados."]);
    exit;
}

// --- LÓGICA PARA GERAR O PAGAMENTO DO PLANO ---
$plan_stmt = $conexao->prepare("SELECT * FROM plans WHERE id = ? AND active = 1");
$plan_stmt->bind_param("i", $id);
$plan_stmt->execute();
$plan = $plan_stmt->get_result()->fetch_assoc();
$plan_stmt->close();

if (!$plan) {
    echo json_encode(["success" => false, "message" => "Plano não encontrado ou inativo."]);
    exit;
}

$transaction_amount = (float)$plan['price'];
$description = "Assinatura Plano: " . $plan['name'];

$conexao->begin_transaction();
try {
    $start_date = date('Y-m-d H:i:s');
    $expiration_date = date('Y-m-d H:i:s', strtotime($start_date . ' + ' . $plan['duration_days'] . ' days'));
    
    $sub_stmt = $conexao->prepare("INSERT INTO subscriptions (user_id, plan_id, start_date, expiration_date, status) VALUES (?, ?, ?, ?, 'pending')");
    $sub_stmt->bind_param("iiss", $user_id, $plan['id'], $start_date, $expiration_date);
    $sub_stmt->execute();
    $subscription_id = $conexao->insert_id;
    $sub_stmt->close();
    
    $metadata = [
        "type" => "subscription",
        "user_id_platform" => $user_id,
        "subscription_id" => $subscription_id,
        "plan_id" => $plan['id'],
        "plan_name" => $plan['name']
    ];
    $conexao->commit();
} catch (Exception $e) {
    $conexao->rollback();
    echo json_encode(["success" => false, "message" => "Erro ao registar a assinatura na base de dados."]);
    exit;
}


// --- CHAMADA À API DO MERCADO PAGO (CORRIGIDA) ---
$access_token = MERCADO_PAGO_ACCESS_TOKEN;
$data = [
    "transaction_amount" => $transaction_amount,
    "description" => $description,
    "payment_method_id" => "pix",
    "payer" => [
        "email" => 'sac.gangstore@gmail.com',
        "first_name" => $user_data['nome'],
        "identification" => ["type" => "CPF", "number" => "15008572709"],
    ],
    "metadata" => $metadata,
    // Garante que o MP sabe onde notificar sobre o pagamento
    "notification_url" => "https://herometodos.com.br/confirmar_compra_pix.php" 
];

$ch = curl_init("https://api.mercadopago.com/v1/payments");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer " . $access_token, 
    "Content-Type: application/json"
]);
// **A CORREÇÃO ESTÁ AQUI: Especifica que o método é POST**
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
$response_mp_json = curl_exec($ch);
curl_close($ch);
$response_mp = json_decode($response_mp_json, true);

if (isset($response_mp['id'])) {
    $conexao->query("UPDATE subscriptions SET mercadopago_payment_id = '".$response_mp['id']."' WHERE id = ".$subscription_id);

    echo json_encode([
        "success" => true,
        "qr_code_base64" => $response_mp["point_of_interaction"]["transaction_data"]["qr_code_base64"],
        "qr_code" => $response_mp["point_of_interaction"]["transaction_data"]["qr_code"],
        "payment_id" => $response_mp["id"],
        "transaction_amount" => $transaction_amount,
        "metadata" => $metadata
    ]);
} else {
    $conexao->query("DELETE FROM subscriptions WHERE id = ".$subscription_id);
    echo json_encode(["success" => false, "message" => "Erro ao comunicar com o Mercado Pago. Verifique as suas credenciais."]);
}

$conexao->close();