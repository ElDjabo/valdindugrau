<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) { header("location: index.php"); exit; }
require_once "../config.php";

$registos_por_pagina = 10;
$pagina_atual = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT, ['options' => ['default' => 1, 'min_range' => 1]]);
$offset = ($pagina_atual - 1) * $registos_por_pagina;

$total_registos_query = $conexao->query("SELECT COUNT(id) as total FROM notificacoes");
$total_registos = $total_registos_query->fetch_assoc()['total'];
$total_paginas = ceil($total_registos / $registos_por_pagina);

$sql = "SELECT id, titulo, mensagem, imagem_url, data_criacao FROM notificacoes ORDER BY id DESC LIMIT ? OFFSET ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("ii", $registos_por_pagina, $offset);
$stmt->execute();
$notificacoes = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerir Notificações - Admin</title>
    <link rel="stylesheet" href="admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>
        <div class="main-container">
            <?php include 'header.php'; ?>
            <main class="content">
                <h2>Gerir Notificações</h2>
                <div class="form-wrapper" style="max-width: 800px; margin-bottom: 2rem;">
                    <h3>Criar Nova Notificação</h3>
                    <form action="processa_notificacao.php" method="post" class="login-form">
                        <div class="input-group"><label>Título</label><input type="text" name="titulo" required></div>
                        <div class="input-group"><label>Mensagem</label><textarea name="mensagem" required rows="4"></textarea></div>
                        <div class="input-group"><label>URL da Imagem (Opcional)</label><input type="text" name="imagem_url" placeholder="https://exemplo.com/imagem.png"></div>
                        <div class="input-group"><label>Link (Opcional)</label><input type="text" name="link_url" placeholder="https://seusite.com/oferta"></div>
                        
                        <div class="input-group" style="display: flex; align-items: center; gap: 10px; margin-top: 1rem;">
                            <input type="checkbox" id="send_telegram" name="send_telegram" value="1" style="width: auto; height: auto;">
                            <label for="send_telegram" style="margin-bottom: 0; font-weight: bold;">📢 Enviar esta notificação para todos os utilizadores no Telegram?</label>
                        </div>
                        <div class="input-group actions"><button type="submit" class="button">Publicar Notificação</button></div>
                    </form>
                </div>

                <h3>Histórico de Notificações (Site)</h3>
                <div class="table-container">
                    <table id="data-table">
                        <thead><tr><th>Título</th><th>Mensagem</th><th>Ações</th></tr></thead>
                        <tbody>
                            <?php while($not = $notificacoes->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($not['titulo']); ?></td>
                                <td><?php echo htmlspecialchars(substr($not['mensagem'], 0, 100)) . '...'; ?></td>
                                <td class="actions"><a href="excluir_notificacao.php?id=<?php echo $not['id']; ?>" onclick="return confirm('Tem certeza?');" title="Excluir"><i class="fas fa-trash-can"></i></a></td>
                            </tr>
                            <?php endwhile; ?>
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