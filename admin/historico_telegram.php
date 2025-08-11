<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) {
    header("location: index.php");
    exit;
}
require_once "../config.php";

// Lógica de Paginação
$registos_por_pagina = 15;
$pagina_atual = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT, ['options' => ['default' => 1, 'min_range' => 1]]);
$offset = ($pagina_atual - 1) * $registos_por_pagina;

$total_registos_query = $conexao->query("SELECT COUNT(id) as total FROM telegram_notifications_log");
$total_registos = $total_registos_query->fetch_assoc()['total'];
$total_paginas = ceil($total_registos / $registos_por_pagina);

$sql = "SELECT titulo, mensagem, imagem_url, total_enviado, data_envio FROM telegram_notifications_log ORDER BY data_envio DESC LIMIT ? OFFSET ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("ii", $registos_por_pagina, $offset);
$stmt->execute();
$historico = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Histórico de Envios para Telegram - Admin</title>
    <link rel="stylesheet" href="admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>
        <div class="main-container">
            <?php include 'header.php'; ?>
            <main class="content">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 2rem;">
                    <h2 style="margin: 0;"><i class="fas fa-history"></i> Histórico de Envios para Telegram</h2>
                    <a href="enviar_notificacao_telegram.php" class="button" style="background-color: #0088cc; width: auto; height: auto; padding: 0.8rem 1.5rem;">
                        <i class="fab fa-telegram-plane" style="margin-right: 0.5rem;"></i> Nova Notificação
                    </a>
                </div>

                <div class="table-container">
                    <table id="data-table">
                        <thead>
                            <tr>
                                <th>Título</th>
                                <th>Mensagem</th>
                                <th>Destinatários</th>
                                <th>Data</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($historico->num_rows > 0): ?>
                                <?php while($row = $historico->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['titulo']); ?></td>
                                    <td>
                                        <?php if($row['imagem_url']): ?>
                                            <span style="color: var(--primary-color-light); font-weight: bold;">[IMAGEM]</span> 
                                        <?php endif; ?>
                                        <?php echo htmlspecialchars(substr($row['mensagem'], 0, 80)) . '...'; ?>
                                    </td>
                                    <td><?php echo $row['total_enviado']; ?> Utilizadores</td>
                                    <td><?php echo date("d/m/Y H:i", strtotime($row['data_envio'])); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" style="text-align: center;">Nenhuma notificação para o Telegram foi enviada ainda.</td>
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