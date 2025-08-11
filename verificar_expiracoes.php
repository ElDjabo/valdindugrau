<?php
// Este script foi desenhado para ser executado automaticamente pelo servidor (Cron Job)
// e não por um utilizador.

// Aumenta o tempo máximo de execução, pois pode haver muitos utilizadores para processar.
set_time_limit(300); // 5 minutos

require_once "config.php";

// --- FUNÇÕES DO TELEGRAM ---

function sendMessage($chat_id, $text) {
    $bot_token = TELEGRAM_BOT_TOKEN;
    $api_url = "https://api.telegram.org/bot" . $bot_token . "/";
    $params = ['chat_id' => $chat_id, 'text' => $text, 'parse_mode' => 'Markdown'];
    @file_get_contents($api_url . "sendMessage?" . http_build_query($params));
}

// Nova função para remover (banir) um utilizador de um grupo
function kickUserFromGroup($group_id, $user_telegram_id) {
    $bot_token = TELEGRAM_BOT_TOKEN;
    $api_url = "https://api.telegram.org/bot" . $bot_token . "/";
    $params = [
        'chat_id' => $group_id,
        'user_id' => $user_telegram_id
    ];
    // banChatMember remove o utilizador. Ele pode voltar a entrar com um novo link de convite.
    @file_get_contents($api_url . "banChatMember?" . http_build_query($params));
}


// --- LÓGICA PRINCIPAL DO ROBÔ ---

echo "Iniciando verificação de assinaturas expiradas...\n";

// 1. Busca todas as assinaturas que estão 'ativas' mas cuja data de expiração já passou.
$sql = "SELECT s.id as subscription_id, s.user_id, u.telegram_id, p.telegram_group_id, p.name as plan_name
        FROM subscriptions s
        JOIN usuarios u ON s.user_id = u.id
        JOIN plans p ON s.plan_id = p.id
        WHERE s.status = 'active' AND s.expiration_date < NOW()";

$result = $conexao->query($sql);

if ($result && $result->num_rows > 0) {
    echo $result->num_rows . " assinatura(s) expirada(s) encontrada(s).\n";

    while ($sub = $result->fetch_assoc()) {
        $subscription_id = $sub['subscription_id'];
        $telegram_id = $sub['telegram_id'];
        $group_id = $sub['telegram_group_id'];
        $plan_name = $sub['plan_name'];

        // 2. Atualiza o status da assinatura para 'expired' na base de dados.
        $conexao->query("UPDATE subscriptions SET status = 'expired' WHERE id = " . $subscription_id);
        echo " - Assinatura #$subscription_id atualizada para 'expired'.\n";

        // 3. Se o utilizador tiver um Telegram associado, remove-o do grupo e notifica-o.
        if (!empty($telegram_id) && !empty($group_id)) {
            
            // Remove o utilizador do grupo
            kickUserFromGroup($group_id, $telegram_id);
            echo "   - Utilizador $telegram_id removido do grupo $group_id.\n";

            // Envia uma notificação privada para o utilizador
            $message = "Olá! A sua assinatura do *" . htmlspecialchars($plan_name) . "* expirou.\n\n";
            $message .= "O seu acesso ao grupo VIP foi revogado. Para continuar a ter acesso aos conteúdos exclusivos, por favor, renove a sua assinatura na nossa plataforma.\n\n";
            $message .= "Agradecemos por fazer parte da nossa comunidade!";
            
            sendMessage($telegram_id, $message);
            echo "   - Mensagem de expiração enviada para o utilizador $telegram_id.\n";

            // Pequeno atraso para não sobrecarregar a API do Telegram
            sleep(1); 
        }
    }
} else {
    echo "Nenhuma assinatura expirada encontrada.\n";
}

echo "Verificação concluída.\n";
$conexao->close();
?>