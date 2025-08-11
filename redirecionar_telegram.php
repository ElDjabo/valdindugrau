<?php
session_start();
require_once "config.php";

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: index.php");
    exit;
}

$subscription_id = filter_input(INPUT_GET, 'sub_id', FILTER_VALIDATE_INT);
$user_id = $_SESSION['id'];

if (!$subscription_id) { die("Acesso inválido."); }

// Busca os dados da assinatura E verifica se o link já foi reivindicado
$stmt = $conexao->prepare(
    "SELECT p.telegram_group_id, s.invite_link_claimed 
     FROM subscriptions s 
     JOIN plans p ON s.plan_id = p.id 
     WHERE s.id = ? AND s.user_id = ? AND s.status = 'active'"
);
$stmt->bind_param("ii", $subscription_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$subscription = $result->fetch_assoc();

if ($subscription) {
    // Se o link já foi reivindicado, mostra uma mensagem e para.
    if ($subscription['invite_link_claimed'] == 1) {
        die("O seu link de acesso único para esta assinatura já foi utilizado. Verifique o seu chat com o bot no Telegram ou contacte o suporte.");
    }

    // ### LÓGICA DE SEGURANÇA ADICIONADA ###
    // Marca o link como reivindicado ANTES de gerar o novo
    $conexao->query("UPDATE subscriptions SET invite_link_claimed = 1 WHERE id = " . $subscription_id);
    // #####################################

    function createInviteLink($chat_id) {
        $bot_token = TELEGRAM_BOT_TOKEN;
        $api_url = "https://api.telegram.org/bot" . $bot_token . "/";
        $params = ['chat_id' => $chat_id, 'expire_date' => time() + 3600, 'member_limit' => 1];
        $response = @file_get_contents($api_url . "createChatInviteLink?" . http_build_query($params));
        $data = json_decode($response, true);
        return $data['result']['invite_link'] ?? null;
    }

    $invite_link = createInviteLink($subscription['telegram_group_id']);

    if ($invite_link) {
        header("Location: " . $invite_link);
        exit;
    } else {
        die("Não foi possível gerar o link de convite. Por favor, contacte o suporte.");
    }
} else {
    die("Assinatura inválida ou não ativa.");
}
?>