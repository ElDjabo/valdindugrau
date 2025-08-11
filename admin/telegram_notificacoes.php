<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) { header("location: index.php"); exit; }
require_once "../config.php";

// Busca o histórico de notificações do Telegram
$historico = $conexao->query("SELECT * FROM telegram_notifications_log ORDER BY id DESC LIMIT 50");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Notificações Telegram - Admin</title>
    <link rel="stylesheet" href="admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>
        <div class="main-container">
            <?php include 'header.php'; ?>
            <main class="content">
                <h2><i class="fab fa-telegram-plane"></i> Notificações para o Telegram</h2>
                <div class="form-wrapper" style="max-width: 800px; margin-bottom: 2rem;">
                    <h3>Criar Nova Notificação para o Telegram</h3>
                    <form action="processa_telegram.php" method="post" class="login-form">
                        <div class="input-group"><label>Título (em negrito)</label><input type="text" name="titulo" required></div>
                        <div class="input-group"><label>Mensagem</label><textarea name="mensagem" required rows="4"></textarea></div>
                        <div class="input-group"><label>URL da Imagem (Opcional)</label><input type="text" name="imagem_url" placeholder="https://exemplo.com/imagem.png"></div>
                        <div class="input-group"><label>Link (Opcional)</label><input type="text" name="link_url" placeholder="https://seusite.com/oferta"></div>
                        <div class="input-group actions">
                            <button type="submit" class="button" onclick="return confirm('Tem a certeza de que quer enviar esta notificação para todos os utilizadores do Telegram?');">
                                <i class="fab fa-telegram-plane"></i> Enviar para Todos
                            </button>
                        </div>
                    </form>
                </div>

                <h3>Histórico de Envios para o Telegram</h3>
                <div class="table-container">
                    <table id="data-table">
                        <thead><tr><th>Título</th><th>Mensagem</th><th>Enviado Por</th><th>Total Enviado</th><th>Data</th></tr></thead>
                        <tbody>
                            <?php while($log = $historico->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($log['titulo']); ?></td>
                                <td><?php echo nl2br(htmlspecialchars(substr($log['mensagem'], 0, 100))) . (strlen($log['mensagem']) > 100 ? '...' : ''); ?></td>
                                <td><?php echo htmlspecialchars($log['admin_username']); ?></td>
                                <td><?php echo $log['total_enviado']; ?></td>
                                <td><?php echo date("d/m/Y H:i", strtotime($log['data_envio'])); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </div>
    <script> document.getElementById('sidebar-toggle').addEventListener('click', function() { document.querySelector('.sidebar').classList.toggle('collapsed'); }); </script>
</body>
</html>