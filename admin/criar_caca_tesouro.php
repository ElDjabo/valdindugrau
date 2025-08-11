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

// Verifica se há um evento ativo
$evento_ativo = $conexao->query("SELECT * FROM treasure_hunt_events WHERE status = 'ativo'")->fetch_assoc();

// Função para enviar mensagem para todos os utilizadores
function broadcastTelegramMessage($text) {
    global $conexao;
    $bot_token = TELEGRAM_BOT_TOKEN;
    $api_url = "https://api.telegram.org/bot" . $bot_token . "/";
    
    $result = $conexao->query("SELECT telegram_id FROM usuarios WHERE telegram_id IS NOT NULL");
    $sent_count = 0;
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $params = ['chat_id' => $row['telegram_id'], 'text' => $text, 'parse_mode' => 'Markdown'];
            @file_get_contents($api_url . "sendMessage?" . http_build_query($params));
            $sent_count++;
            usleep(100000); // 0.1 segundos de atraso
        }
    }
    return $sent_count;
}

// Processa o formulário de criação ou cancelamento
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['cancelar_evento']) && $evento_ativo) {
        // Lógica para cancelar o evento
        $conexao->query("UPDATE treasure_hunt_events SET status = 'terminado' WHERE id = " . $evento_ativo['id']);
        broadcastTelegramMessage("❌ A Caça ao Tesouro foi cancelada pelo administrador.");
        $feedback_message = "Evento cancelado com sucesso!";
        $feedback_type = 'success';
        $evento_ativo = null; // Atualiza a variável para esconder o formulário de cancelamento
    } 
    elseif (isset($_POST['criar_evento'])) {
        if ($evento_ativo) {
            $feedback_message = "Já existe um evento de Caça ao Tesouro ativo. Cancele o atual antes de criar um novo.";
            $feedback_type = 'error';
        } else {
            $premio = filter_input(INPUT_POST, 'premio', FILTER_VALIDATE_INT);
            $palavra_chave = strtolower(trim($_POST['palavra_chave']));
            $pista = trim($_POST['pista']);

            if ($premio && !empty($palavra_chave) && !empty($pista)) {
                $stmt = $conexao->prepare("INSERT INTO treasure_hunt_events (premio, palavra_chave, pista) VALUES (?, ?, ?)");
                $stmt->bind_param("iss", $premio, $palavra_chave, $pista);
                $stmt->execute();
                
                $mensagem_broadcast = "🏹 *Uma nova Caça ao Tesouro começou!*\n\n";
                $mensagem_broadcast .= "*Pista:* " . htmlspecialchars($pista) . "\n\n";
                $mensagem_broadcast .= "O primeiro a enviar a resposta correta com o comando `/clamar <resposta>` ganha *" . $premio . " Hero Coins*! Boa sorte!";

                broadcastTelegramMessage($mensagem_broadcast);

                $feedback_message = "Caça ao Tesouro iniciada e notificação enviada para os utilizadores!";
                $feedback_type = 'success';
                $evento_ativo = $conexao->query("SELECT * FROM treasure_hunt_events WHERE status = 'ativo'")->fetch_assoc();
            } else {
                $feedback_message = "Por favor, preencha todos os campos corretamente.";
                $feedback_type = 'error';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Caça ao Tesouro - Admin</title>
    <link rel="stylesheet" href="admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>
        <div class="main-container">
            <?php include 'header.php'; ?>
            <main class="content">
                <h2><i class="fas fa-gem"></i> Caça ao Tesouro</h2>
                
                <?php if ($feedback_message): ?>
                    <p class="<?php echo $feedback_type === 'success' ? 'success-message' : 'error-message'; ?>" style="margin-bottom: 1.5rem; text-align: center;">
                        <?php echo $feedback_message; ?>
                    </p>
                <?php endif; ?>

                <?php if ($evento_ativo): ?>
                <div class="form-wrapper" style="max-width: 800px; border-color: var(--red);">
                    <h3 style="text-align: center;">Evento Ativo</h3>
                    <p style="text-align: center; color: var(--text-secondary);">Já existe uma caça ao tesouro em andamento.</p>
                    <ul>
                        <li><strong>Pista:</strong> <?php echo htmlspecialchars($evento_ativo['pista']); ?></li>
                        <li><strong>Palavra-Chave:</strong> <?php echo htmlspecialchars($evento_ativo['palavra_chave']); ?></li>
                        <li><strong>Prémio:</strong> <?php echo $evento_ativo['premio']; ?> Hero Coins</li>
                    </ul>
                    <form action="criar_caca_tesouro.php" method="post" class="login-form">
                        <div class="input-group actions">
                            <button type="submit" name="cancelar_evento" class="button cancel">Cancelar Evento Atual</button>
                        </div>
                    </form>
                </div>
                <?php else: ?>
                <div class="form-wrapper" style="max-width: 800px;">
                    <h3>Criar Novo Evento</h3>
                    <form action="criar_caca_tesouro.php" method="post" class="login-form">
                        <div class="input-group">
                            <label>Prémio (em Hero Coins)</label>
                            <input type="number" name="premio" required placeholder="Ex: 100">
                        </div>
                        <div class="input-group">
                            <label>Palavra-Chave Secreta</label>
                            <input type="text" name="palavra_chave" required placeholder="A resposta que o utilizador deve enviar. Ex: samurai">
                        </div>
                        <div class="input-group">
                            <label>Pista</label>
                            <textarea name="pista" required rows="4" placeholder="A pista que será enviada para todos os utilizadores."></textarea>
                        </div>
                        <div class="input-group actions">
                            <button type="submit" name="criar_evento" class="button">Iniciar Evento e Notificar Todos</button>
                        </div>
                    </form>
                </div>
                <?php endif; ?>
            </main>
        </div>
    </div>
    <script> document.getElementById('sidebar-toggle').addEventListener('click', function() { document.querySelector('.sidebar').classList.toggle('collapsed'); }); </script>
</body>
</html>