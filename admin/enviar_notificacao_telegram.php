<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) {
    header("location: index.php");
    exit;
}
require_once "../config.php";

$feedback_message = '';
$feedback_type = '';

function sendTelegramMessage($chat_id, $text) {
    $bot_token = TELEGRAM_BOT_TOKEN;
    $api_url = "https://api.telegram.org/bot" . $bot_token . "/";
    $params = ['chat_id' => $chat_id, 'text' => $text, 'parse_mode' => 'Markdown', 'disable_web_page_preview' => true];
    @file_get_contents($api_url . "sendMessage?" . http_build_query($params));
}

function sendTelegramPhoto($chat_id, $photo_url, $caption) {
    $bot_token = TELEGRAM_BOT_TOKEN;
    $api_url = "https://api.telegram.org/bot" . $bot_token . "/";
    $params = ['chat_id' => $chat_id, 'photo' => $photo_url, 'caption' => $caption, 'parse_mode' => 'Markdown'];
    @file_get_contents($api_url . "sendPhoto?" . http_build_query($params));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = trim($_POST['titulo']);
    $mensagem = trim($_POST['mensagem']);
    $imagem_url = trim($_POST['imagem_url']);
    $link_url = trim($_POST['link_url']); // Captura o novo campo de link

    $db_imagem_url = !empty($imagem_url) ? $imagem_url : null;
    $db_link_url = !empty($link_url) ? $link_url : null;

    if (!empty($titulo) && !empty($mensagem)) {
        
        $telegram_caption = "🔔 *" . htmlspecialchars($titulo) . "*\n\n" . htmlspecialchars($mensagem);
        // Adiciona o botão de link se um URL for fornecido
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
                usleep(100000);
            }
        }

        // Salva no log, agora incluindo o link
        $stmt_log = $conexao->prepare("INSERT INTO telegram_notifications_log (titulo, mensagem, imagem_url, link_url, total_enviado) VALUES (?, ?, ?, ?, ?)");
        $stmt_log->bind_param("ssssi", $titulo, $mensagem, $db_imagem_url, $db_link_url, $sent_count);
        $stmt_log->execute();
        $stmt_log->close();

        if ($sent_count > 0) {
            $feedback_message = "Notificação enviada com sucesso para " . $sent_count . " utilizador(es)!";
            $feedback_type = 'success';
        } else {
            $feedback_message = "Nenhum utilizador com Telegram associado foi encontrado.";
            $feedback_type = 'error';
        }

    } else {
        $feedback_message = "Por favor, preencha o título e a mensagem.";
        $feedback_type = 'error';
    }
}

// Lógica para buscar o histórico
$registos_por_pagina = 10;
$pagina_atual = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT, ['options' => ['default' => 1, 'min_range' => 1]]);
$offset = ($pagina_atual - 1) * $registos_por_pagina;

$total_registos_query = $conexao->query("SELECT COUNT(id) as total FROM telegram_notifications_log");
$total_registos = $total_registos_query->fetch_assoc()['total'];
$total_paginas = ceil($total_registos / $registos_por_pagina);

$sql_historico = "SELECT titulo, mensagem, imagem_url, link_url, total_enviado, data_envio FROM telegram_notifications_log ORDER BY data_envio DESC LIMIT ? OFFSET ?";
$stmt_historico = $conexao->prepare($sql_historico);
$stmt_historico->bind_param("ii", $registos_por_pagina, $offset);
$stmt_historico->execute();
$historico = $stmt_historico->get_result();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Notificações para Telegram - Admin</title>
    <link rel="stylesheet" href="admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>
        <div class="main-container">
            <?php include 'header.php'; ?>
            <main class="content">
                <div class="form-wrapper" style="max-width: 800px; margin-bottom: 2rem;">
                    <h2><i class="fab fa-telegram-plane"></i> Enviar Notificação para o Telegram</h2>
                    <p style="text-align: center; margin-top: -1.5rem; color: var(--text-secondary); margin-bottom: 2rem;">
                        Esta mensagem será enviada para todos os utilizadores que vincularam a conta ao bot.
                    </p>

                    <?php if ($feedback_message): ?>
                        <p class="<?php echo $feedback_type === 'success' ? 'success-message' : 'error-message'; ?>" style="margin-bottom: 1.5rem; text-align: center;">
                            <?php echo $feedback_message; ?>
                        </p>
                    <?php endif; ?>

                    <form action="enviar_notificacao_telegram.php" method="post" class="login-form">
                        <div class="input-group">
                            <label>Título da Notificação</label>
                            <input type="text" name="titulo" required placeholder="Ex: Novo Item na Loja!">
                        </div>
                        <div class="input-group">
                            <label>Mensagem</label>
                            <textarea name="mensagem" required rows="6" placeholder="Escreva a sua mensagem aqui..."></textarea>
                        </div>
                        <div class="input-group">
                            <label>URL da Imagem (Opcional)</label>
                            <input type="text" name="imagem_url" placeholder="https://exemplo.com/imagem.png">
                            <small>Se preenchido, a mensagem será enviada como legenda da imagem.</small>
                        </div>
                        <div class="input-group">
                            <label>Link (Opcional)</label>
                            <input type="text" name="link_url" placeholder="https://herometodos.com.br/loja">
                            <small>Se preenchido, um botão "Clique aqui para ver mais" será adicionado à mensagem.</small>
                        </div>
                        <div class="input-group actions">
                            <button type="submit" class="button">Enviar para Todos</button>
                        </div>
                    </form>
                </div>

                <h3><i class="fas fa-history"></i> Histórico de Envios para Telegram</h3>
                <div class="table-container">
                    <table id="data-table">
                        <thead>
                            <tr>
                                <th>Título</th>
                                <th>Mensagem</th>
                                <th>Extras</th>
                                <th>Destinatários</th>
                                <th>Data</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($historico->num_rows > 0): ?>
                                <?php while($row = $historico->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['titulo']); ?></td>
                                    <td><?php echo htmlspecialchars(substr($row['mensagem'], 0, 80)) . '...'; ?></td>
                                    <td>
                                        <?php if($row['imagem_url']): ?>
                                            <i class="fas fa-image" title="Contém imagem"></i>
                                        <?php endif; ?>
                                        <?php if($row['link_url']): ?>
                                            <i class="fas fa-link" title="Contém link" style="margin-left: 8px;"></i>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo $row['total_enviado']; ?> Utilizadores</td>
                                    <td><?php echo date("d/m/Y H:i", strtotime($row['data_envio'])); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" style="text-align: center;">Nenhuma notificação para o Telegram foi enviada ainda.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="pagination">
                    <?php if ($total_paginas > 1): ?>
                        <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
                            <a href="?page=<?php echo $i; ?>" class="<?php echo ($i == $pagina_atual) ? 'active' : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>
                    <?php endif; ?>
                </div>
            </main>
        </div>
    </div>
    <script> document.getElementById('sidebar-toggle').addEventListener('click', function() { document.querySelector('.sidebar').classList.toggle('collapsed'); }); </script>
</body>
</html>