<?php
// Define o fuso horário para garantir que os logs tenham a hora correta
date_default_timezone_set('America/Sao_Paulo');
require_once "config.php";
header('Content-Type: application/json');

// --- FUNÇÕES DE DIAGNÓSTICO E TELEGRAM ---
function write_log($message) {
    // Esta função cria um log para nos ajudar a encontrar erros.
    $log_file = __DIR__ . '/webhook_subscription_log.txt';
    file_put_contents($log_file, "[" . date('Y-m-d H:i:s') . "] " . $message . "\n", FILE_APPEND);
}

function notifyTelegram($telegram_id, $message) {
    $bot_token = TELEGRAM_BOT_TOKEN;
    $api_url = "https://api.telegram.org/bot" . $bot_token . "/";
    $params = ['chat_id' => $telegram_id, 'text' => $message, 'parse_mode' => 'Markdown'];
    @file_get_contents($api_url . "sendMessage?" . http_build_query($params));
}

function createInviteLink($chat_id) {
    $bot_token = TELEGRAM_BOT_TOKEN;
    $api_url = "https://api.telegram.org/bot" . $bot_token . "/";
    $params = [
        'chat_id' => $chat_id,
        'expire_date' => time() + 86400, // Link válido por 1 dia
        'member_limit' => 1, // Link de uso único
    ];
    $response_json = @file_get_contents($api_url . "createChatInviteLink?" . http_build_query($params));
    
    if ($response_json === FALSE) {
        write_log("FALHA CRÍTICA: Não foi possível comunicar com a API do Telegram para criar o link de convite para o chat ID: " . $chat_id);
        return null;
    }
    
    $data = json_decode($response_json, true);
    if (isset($data['result']['invite_link'])) {
        write_log("SUCESSO: Link de convite criado para o chat ID " . $chat_id);
        return $data['result']['invite_link'];
    } else {
        // A resposta de erro do Telegram estará aqui!
        write_log("FALHA: A API do Telegram não retornou um link de convite. Resposta do Telegram: " . $response_json);
        return null;
    }
}

// --- LÓGICA DO WEBHOOK ---
$webhook_data = json_decode(file_get_contents("php://input"), true);
write_log("-> Webhook recebido: " . json_encode($webhook_data));

if (isset($webhook_data['type']) && $webhook_data['type'] === 'payment') {
    $payment_id = $webhook_data['data']['id'] ?? null;
    if (!$payment_id) { 
        write_log("FALHA: Nenhum ID de pagamento na notificação.");
        exit; 
    }

    $access_token = MERCADO_PAGO_ACCESS_TOKEN;
    $ch = curl_init("https://api.mercadopago.com/v1/payments/{$payment_id}");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Authorization: Bearer " . $access_token]);
    $response_mp_json = curl_exec($ch);
    curl_close($ch);
    $payment_info = json_decode($response_mp_json, true);

    if (isset($payment_info['status']) && $payment_info['status'] === 'approved') {
        write_log("Pagamento $payment_id APROVADO.");
        $metadata = $payment_info['metadata'] ?? [];
        
        if (($metadata['type'] ?? '') === 'subscription') {
            $subscription_id = $metadata['subscription_id'] ?? null;
            if (!$subscription_id) { write_log("FALHA: 'subscription_id' ausente nos metadados."); exit; }

            $sub_check_stmt = $conexao->prepare("SELECT * FROM subscriptions WHERE id = ?");
            $sub_check_stmt->bind_param("i", $subscription_id);
            $sub_check_stmt->execute();
            $sub_check = $sub_check_stmt->get_result()->fetch_assoc();
            $sub_check_stmt->close();

            if ($sub_check && $sub_check['status'] === 'active') {
                write_log("AVISO: Assinatura $subscription_id já estava ativa. Nenhuma ação tomada.");
                http_response_code(200); exit;
            }

            // Ativa a assinatura
            $conexao->query("UPDATE subscriptions SET status = 'active', mercadopago_payment_id = '$payment_id' WHERE id = $subscription_id");
            write_log("BD: Assinatura $subscription_id marcada como ATIVA.");
            
            // Busca dados para enviar o link
            $user_id = $sub_check['user_id'];
            $plan_id = $sub_check['plan_id'];
            $user_tel_stmt = $conexao->prepare("SELECT telegram_id FROM usuarios WHERE id = ?");
            $user_tel_stmt->bind_param("i", $user_id);
            $user_tel_stmt->execute();
            $user_tel = $user_tel_stmt->get_result()->fetch_assoc();
            $user_tel_stmt->close();

            $plan_tel_stmt = $conexao->prepare("SELECT name, telegram_group_id FROM plans WHERE id = ?");
            $plan_tel_stmt->bind_param("i", $plan_id);
            $plan_tel_stmt->execute();
            $plan_tel = $plan_tel_stmt->get_result()->fetch_assoc();
            $plan_tel_stmt->close();

            if ($user_tel && $plan_tel && !empty($user_tel['telegram_id']) && !empty($plan_tel['telegram_group_id'])) {
                write_log("Tentando criar link para o grupo ID " . $plan_tel['telegram_group_id'] . " para o utilizador ID " . $user_id);
                $invite_link = createInviteLink($plan_tel['telegram_group_id']);
                
                if ($invite_link) {
                    $message = "✅ *Assinatura Ativada!*\n\n" .
                               "O seu pagamento para o *" . $plan_tel['name'] . "* foi confirmado.\n\n" .
                               "Use o seu link de convite exclusivo para entrar no grupo:\n" . $invite_link;
                    notifyTelegram($user_tel['telegram_id'], $message);
                    write_log("SUCESSO: Mensagem com link enviada para o telegram_id " . $user_tel['telegram_id']);
                } else {
                    write_log("FALHA FINAL: A função createInviteLink não retornou um link.");
                }

            } else {
                write_log("FALHA: Não foi possível enviar o link. Dados em falta na base de dados: telegram_id do utilizador ou telegram_group_id do plano.");
            }
        }
        http_response_code(200);
    } else {
        write_log("AVISO: Pagamento $payment_id não foi aprovado. Status: " . ($payment_info['status'] ?? 'desconhecido'));
    }
}
$conexao->close();
?>