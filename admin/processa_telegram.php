<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) { exit; }
require_once "../config.php";

// Defina o seu token do bot aqui ou, idealmente, no seu ficheiro config.php
if (!defined('TELEGRAM_BOT_TOKEN')) {
    define('TELEGRAM_BOT_TOKEN', 'SEU_TOKEN_AQUI'); // SUBSTITUA PELO SEU TOKEN REAL
}

function sendTelegramMessage($chat_id, $text) {
    $bot_token = TELEGRAM_BOT_TOKEN;
    $api_url = "https://api.telegram.org/bot" . $bot_token . "/sendMessage";
    $params = ['chat_id' => $chat_id, 'text' => $text, 'parse_mode' => 'Markdown', 'disable_web_page_preview' => true];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $api_url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_exec($ch);
    curl_close($ch);
}

function sendTelegramPhoto($chat_id, $photo_url, $caption) {
    $bot_token = TELEGRAM_BOT_TOKEN;
    $api_url = "https://api.telegram.org/bot" . $bot_token . "/sendPhoto";
    $params = ['chat_id' => $chat_id, 'photo' => $photo_url, 'caption' => $caption, 'parse_mode' => 'Markdown'];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $api_url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_exec($ch);
    curl_close($ch);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = trim($_POST['titulo']);
    $mensagem = trim($_POST['mensagem']);
    $imagem_url = trim($_POST['imagem_url']) ?: null;
    $link_url = trim($_POST['link_url']) ?: null;
    $admin_id = $_SESSION['admin_id'];
    $admin_username = $_SESSION['admin_username'];

    $telegram_caption = "🔔 *" . $titulo . "*\n\n" . $mensagem;
    if ($link_url) {
        $telegram_caption .= "\n\n[Clique aqui para ver mais](" . $link_url . ")";
    }

    $result = $conexao->query("SELECT telegram_chat_id FROM usuarios WHERE telegram_chat_id IS NOT NULL");
    
    $sent_count = 0;
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            if ($imagem_url) {
                sendTelegramPhoto($row['telegram_chat_id'], $imagem_url, $telegram_caption);
            } else {
                sendTelegramMessage($row['telegram_chat_id'], $telegram_caption);
            }
            $sent_count++;
            usleep(100000); // Pausa de 0.1s para não sobrecarregar a API
        }
    }

    // Salva no log do Telegram e no log geral de admin
    $stmt_log = $conexao->prepare("INSERT INTO telegram_notifications_log (admin_id, admin_username, titulo, mensagem, imagem_url, link_url, total_enviado) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt_log->bind_param("isssssi", $admin_id, $admin_username, $titulo, $mensagem, $imagem_url, $link_url, $sent_count);
    $stmt_log->execute();
    $stmt_log->close();

    $acao_telegram = "ENVIOU_TELEGRAM";
    $detalhes_telegram = "$admin_username enviou a notificação '$titulo' para $sent_count utilizador(es) no Telegram.";
    $log_stmt_telegram = $conexao->prepare("INSERT INTO admin_logs (admin_id, admin_username, acao, detalhes) VALUES (?, ?, ?, ?)");
    $log_stmt_telegram->bind_param("isss", $admin_id, $admin_username, $acao_telegram, $detalhes_telegram);
    $log_stmt_telegram->execute();
    $log_stmt_telegram->close();
}

header("location: telegram_notificacoes.php");
exit;
?>