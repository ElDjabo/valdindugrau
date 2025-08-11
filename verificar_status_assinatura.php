<?php
session_start();
require_once "config.php";
header('Content-Type: application/json');

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    echo json_encode(['status' => 'error', 'message' => 'Não autenticado.']);
    exit;
}

$subscription_id = filter_input(INPUT_GET, 'sub_id', FILTER_VALIDATE_INT);

if (!$subscription_id) {
    echo json_encode(['status' => 'error', 'message' => 'ID da assinatura em falta.']);
    exit;
}

// Verifica o status da assinatura na base de dados
$stmt = $conexao->prepare("SELECT status FROM subscriptions WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $subscription_id, $_SESSION['id']);
$stmt->execute();
$result = $stmt->get_result();
$subscription = $result->fetch_assoc();

if ($subscription) {
    // Se a assinatura estiver ativa, gera e retorna o link de convite
    if ($subscription['status'] === 'active') {
        
        function createInviteLink($chat_id) {
            $bot_token = TELEGRAM_BOT_TOKEN;
            $api_url = "https://api.telegram.org/bot" . $bot_token . "/";
            $params = ['chat_id' => $chat_id, 'expire_date' => time() + 86400, 'member_limit' => 1];
            $response = @file_get_contents($api_url . "createChatInviteLink?" . http_build_query($params));
            $data = json_decode($response, true);
            return $data['result']['invite_link'] ?? null;
        }

        // Busca os dados do plano para obter o ID do grupo
        $sub_data_stmt = $conexao->prepare("SELECT p.name, p.telegram_group_id FROM subscriptions s JOIN plans p ON s.plan_id = p.id WHERE s.id = ?");
        $sub_data_stmt->bind_param("i", $subscription_id);
        $sub_data_stmt->execute();
        $sub_data = $sub_data_stmt->get_result()->fetch_assoc();

        if ($sub_data) {
            $invite_link = createInviteLink($sub_data['telegram_group_id']);
            if ($invite_link) {
                echo json_encode(['status' => 'active', 'invite_link' => $invite_link, 'plan_name' => $sub_data['name']]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Erro ao gerar o link do Telegram. Contacte o suporte.']);
            }
        }
    } else {
        // Se ainda estiver pendente, informa o frontend
        echo json_encode(['status' => 'pending']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Assinatura não encontrada.']);
}

$conexao->close();
?>