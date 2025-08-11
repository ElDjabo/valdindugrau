<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) { exit; }
require_once "../config.php";

// Função para enviar mensagem de texto ao Telegram
function sendTelegramMessage($chat_id, $text) {
    $bot_token = TELEGRAM_BOT_TOKEN; // Certifique-se de que esta constante está definida no seu config.php
    $api_url = "https://api.telegram.org/bot" . $bot_token . "/";
    $params = ['chat_id' => $chat_id, 'text' => $text, 'parse_mode' => 'Markdown', 'disable_web_page_preview' => true];
    @file_get_contents($api_url . "sendMessage?" . http_build_query($params));
}

// Função para enviar foto ao Telegram
function sendTelegramPhoto($chat_id, $photo_url, $caption) {
    $bot_token = TELEGRAM_BOT_TOKEN; // Certifique-se de que esta constante está definida no seu config.php
    $api_url = "https://api.telegram.org/bot" . $bot_token . "/";
    $params = ['chat_id' => $chat_id, 'photo' => $photo_url, 'caption' => $caption, 'parse_mode' => 'Markdown'];
    @file_get_contents($api_url . "sendPhoto?" . http_build_query($params));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = trim($_POST['titulo']);
    $mensagem = trim($_POST['mensagem']);
    $imagem_url = trim($_POST['imagem_url']);
    $link_url = trim($_POST['link_url']);
    $send_to_telegram = isset($_POST['send_telegram']) && $_POST['send_telegram'] == '1';
    
    $db_imagem_url = !empty($imagem_url) ? $imagem_url : null;
    $db_link_url = !empty($link_url) ? $link_url : null;

    // 1. Salva a notificação na base de dados (para o histórico do site)
    $stmt = $conexao->prepare("INSERT INTO notificacoes (titulo, mensagem, imagem_url, link_url) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $titulo, $mensagem, $db_imagem_url, $db_link_url);
    
    if ($stmt->execute()) {
        // --- NOVO: Registar a ação no log de atividades do admin ---
        $admin_id = $_SESSION['admin_id'];
        $admin_username = $_SESSION['admin_username'];
        $acao = "ENVIOU_NOTIFICACAO";
        $detalhes = "$admin_username enviou a notificação do site com o título: '$titulo'.";
        
        $log_stmt = $conexao->prepare("INSERT INTO admin_logs (admin_id, admin_username, acao, detalhes) VALUES (?, ?, ?, ?)");
        $log_stmt->bind_param("isss", $admin_id, $admin_username, $acao, $detalhes);
        $log_stmt->execute();
        $log_stmt->close();
        // --- FIM DO REGISTO ---
    }
    $stmt->close();

    // 2. Se a checkbox foi marcada, envia para o Telegram
    if ($send_to_telegram) {
        $telegram_caption = "🔔 *" . htmlspecialchars($titulo) . "*\n\n" . htmlspecialchars($mensagem);
        if ($db_link_url) {
            $telegram_caption .= "\n\n[Clique aqui para ver mais](" . $db_link_url . ")";
        }

        $result = $conexao->query("SELECT telegram_id FROM usuarios WHERE telegram_id IS NOT NULL");
        
        $sent_count = 0;
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                if ($db_imagem_url) {
                    sendTelegramPhoto($row['telegram_id'], $db_imagem_url, $telegram_caption);
                } else {
                    sendTelegramMessage($row['telegram_id'], $telegram_caption);
                }
                $sent_count++;
                usleep(100000); // Pausa para não sobrecarregar a API do Telegram
            }
        }

        // Salva no log do Telegram
        $stmt_log = $conexao->prepare("INSERT INTO telegram_notifications_log (titulo, mensagem, imagem_url, link_url, total_enviado) VALUES (?, ?, ?, ?, ?)");
        $stmt_log->bind_param("ssssi", $titulo, $mensagem, $db_imagem_url, $db_link_url, $sent_count);
        $stmt_log->execute();
        $stmt_log->close();

        // --- NOVO: Registar a ação de envio para o Telegram no log do admin ---
        $acao_telegram = "ENVIOU_TELEGRAM";
        $detalhes_telegram = "$admin_username enviou a notificação '$titulo' para $sent_count utilizador(es) no Telegram.";
        
        $log_stmt_telegram = $conexao->prepare("INSERT INTO admin_logs (admin_id, admin_username, acao, detalhes) VALUES (?, ?, ?, ?)");
        $log_stmt_telegram->bind_param("isss", $_SESSION['admin_id'], $_SESSION['admin_username'], $acao_telegram, $detalhes_telegram);
        $log_stmt_telegram->execute();
        $log_stmt_telegram->close();
        // --- FIM DO REGISTO ---
    }
}

header("location: gerenciar_notificacoes.php");
exit;
?>