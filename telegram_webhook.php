<?php
require_once "config.php"; 

// --- CONFIGURAÇÕES ---
$bot_token = TELEGRAM_BOT_TOKEN; 
$api_url = "https://api.telegram.org/bot" . $bot_token . "/";

// --- FUNÇÕES AUXILIARES DO BOT ---
function sendMessage($chat_id, $text, $keyboard = null) {
    global $api_url;
    $params = ['chat_id' => $chat_id, 'text' => $text, 'parse_mode' => 'Markdown'];
    if ($keyboard) { $params['reply_markup'] = json_encode($keyboard); }
    @file_get_contents($api_url . "sendMessage?" . http_build_query($params));
}

// --- PROCESSAMENTO DO WEBHOOK ---
$update = json_decode(file_get_contents("php://input"), TRUE);
if (!$update) { exit; }

$chat_id = $update['message']['chat']['id'] ?? $update['callback_query']['message']['chat']['id'] ?? null;
$message_text = $update['message']['text'] ?? null;
$callback_data = $update['callback_query']['data'] ?? null;
$telegram_user_id = $update['message']['from']['id'] ?? $update['callback_query']['from']['id'] ?? null;
$telegram_user_name = $update['message']['from']['first_name'] ?? $update['callback_query']['from']['first_name'] ?? '';

if (!$chat_id) { exit; }

// --- LÓGICA PRINCIPAL ---

// 1. Verifica primeiro se é um comando /start com um código ("Link Mágico")
if (isset($message_text) && strpos($message_text, '/start ') === 0) {
    $link_code = trim(substr($message_text, 7));

    if (!empty($link_code)) {
        $stmt_find = $conexao->prepare("SELECT id, username FROM usuarios WHERE telegram_link_code = ? AND telegram_id IS NULL");
        $stmt_find->bind_param("s", $link_code);
        $stmt_find->execute();
        $result = $stmt_find->get_result();
        
        if ($result->num_rows === 1) {
            $user_to_link = $result->fetch_assoc();
            $user_id_to_link = $user_to_link['id'];

            // Vincula a conta e apaga o código para não ser reutilizado
            $stmt_link = $conexao->prepare("UPDATE usuarios SET telegram_id = ?, telegram_link_code = NULL WHERE id = ?");
            $stmt_link->bind_param("ii", $telegram_user_id, $user_id_to_link);
            $stmt_link->execute();
            
            sendMessage($chat_id, "✅ Olá, " . htmlspecialchars($user_to_link['username']) . "! A sua conta Hero Métodos foi vinculada com sucesso a este chat.");
            sendMessage($chat_id, "Use /ajuda para ver a lista de comandos disponíveis.");

        } else {
            sendMessage($chat_id, "😕 Este link de vinculação é inválido ou já foi utilizado. Por favor, gere um novo no seu perfil no site.");
        }
        $stmt_find->close();
    }
}
// 2. Se não for um link mágico, a lógica normal continua
else {
    $stmt_check = $conexao->prepare("SELECT id, nome, username, telegram_alertas_mercado FROM usuarios WHERE telegram_id = ?");
    $stmt_check->bind_param("i", $telegram_user_id);
    $stmt_check->execute();
    $user = $stmt_check->get_result()->fetch_assoc();
    $stmt_check->close();

    // Lógica para mensagens de texto
    if ($message_text) {
        if (strpos($message_text, '/clamar') === 0) {
            if (!$user) { sendMessage($chat_id, "⚠️ Você precisa de associar a sua conta primeiro para participar. Use /start."); exit; }
            $evento_ativo = $conexao->query("SELECT * FROM treasure_hunt_events WHERE status = 'ativo'")->fetch_assoc();
            if ($evento_ativo) {
                $resposta_utilizador = trim(strtolower(substr($message_text, 8)));
                if (empty($resposta_utilizador)) { sendMessage($chat_id, "🤔 Por favor, envie a sua resposta junto com o comando. Ex: `/clamar samurai`"); }
                elseif ($resposta_utilizador === $evento_ativo['palavra_chave']) {
                    $vencedor_id = $user['id']; $premio = $evento_ativo['premio'];
                    $conexao->prepare("UPDATE treasure_hunt_events SET status = 'terminado', vencedor_id = ?, data_fim = NOW() WHERE id = ?")->bind_param("ii", $vencedor_id, $evento_ativo['id'])->execute();
                    $conexao->prepare("UPDATE usuarios SET creditos = creditos + ? WHERE id = ?")->bind_param("ii", $premio, $vencedor_id)->execute();
                    sendMessage($chat_id, "🎉 PARABÉNS, " . htmlspecialchars($user['nome']) . "! Você acertou e ganhou *" . $premio . " Hero Coins*!");
                    $anuncio = "🏁 A Caça ao Tesouro terminou! O vencedor foi *" . htmlspecialchars($user['nome']) . "*. Fique atento para os próximos eventos!";
                    $result_todos = $conexao->query("SELECT telegram_id FROM usuarios WHERE telegram_id IS NOT NULL AND id != " . $vencedor_id);
                    if ($result_todos) { while ($row = $result_todos->fetch_assoc()) { sendMessage($row['telegram_id'], $anuncio); usleep(100000); } }
                } else { sendMessage($chat_id, "❌ Resposta incorreta! Continue a tentar."); }
            } else { sendMessage($chat_id, "🙂 Não há nenhuma Caça ao Tesouro ativa no momento."); }
        }
        elseif ($message_text === '/start') {
            if ($user) { sendMessage($chat_id, "Olá, *" . htmlspecialchars($user['nome']) . "*! 👋\n\nSua conta já está associada. Use /ajuda para ver os comandos."); }
            else { sendMessage($chat_id, "Olá, *" . htmlspecialchars($telegram_user_name) . "*! 👋\n\nPara associar a sua conta, vá ao seu perfil no site Hero Métodos e clique no botão 'Vincular com Telegram'."); }
        }
        elseif ($message_text === '/saldo') {
            if ($user) {
                $stmt_saldo = $conexao->prepare("SELECT creditos FROM usuarios WHERE id = ?"); $stmt_saldo->bind_param("i", $user['id']); $stmt_saldo->execute();
                $saldo_user = $stmt_saldo->get_result()->fetch_assoc(); $stmt_saldo->close();
                sendMessage($chat_id, "🪙 O seu saldo atual é de *" . $saldo_user['creditos'] . " Hero Coins*.");
            } else { sendMessage($chat_id, "⚠️ A sua conta não está associada. Use /start primeiro."); }
        }
        elseif ($message_text === '/alertas') {
             if ($user) {
                $novo_estado = $user['telegram_alertas_mercado'] == 1 ? 0 : 1;
                $stmt_update = $conexao->prepare("UPDATE usuarios SET telegram_alertas_mercado = ? WHERE id = ?");
                $stmt_update->bind_param("ii", $novo_estado, $user['id']); $stmt_update->execute(); $stmt_update->close();
                $mensagem_estado = $novo_estado == 1 ? "🔔 Alertas de mercado *ATIVADOS*." : "🔕 Alertas de mercado *DESATIVADOS*.";
                sendMessage($chat_id, $mensagem_estado);
            } else { sendMessage($chat_id, "⚠️ A sua conta não está associada. Use /start primeiro."); }
        }
        elseif ($message_text === '/ajuda') {
            $help_text = "🤖 *Menu de Ajuda*\n\n" .
                         "*/start* - Associa a sua conta.\n" .
                         "*/saldo* - Verifica o seu saldo.\n" .
                         "*/alertas* - Ativa/desativa alertas do mercado.\n" .
                         "*/clamar <resposta>* - Envia a sua resposta para a Caça ao Tesouro.";
            sendMessage($chat_id, $help_text);
        }
        else {
             if (!$user) {
                sendMessage($chat_id, "😕 Para começar, por favor, vá ao seu perfil no site Hero Métodos e clique no botão 'Vincular com Telegram'.");
            } else {
                sendMessage($chat_id, "Não entendi o comando. Use /ajuda para ver a lista de comandos disponíveis.");
            }
        }
    }
}

$conexao->close();
?>