<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) {
    header("location: index.php");
    exit;
}
require_once "../config.php";

// Marca um saque como concluído
if (isset($_GET['action']) && $_GET['action'] === 'complete' && isset($_GET['id'])) {
    $saque_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if ($saque_id) {
        $stmt = $conexao->prepare("UPDATE saques SET status = 'concluido', data_conclusao = NOW() WHERE id = ? AND status = 'pendente'");
        $stmt->bind_param("i", $saque_id);
        $stmt->execute();
    }
    header("location: gerenciar_saques.php");
    exit;
}

// Busca todos os pedidos de saque
$saques = $conexao->query("
    SELECT s.id, s.valor, s.chave_pix, s.status, s.data_pedido, u.username as vendedor_nome
    FROM saques s
    JOIN usuarios u ON s.vendedor_id = u.id
    ORDER BY s.status ASC, s.data_pedido ASC
");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerir Pedidos de Saque - Admin</title>
    <link rel="stylesheet" href="admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>
        <div class="main-container">
            <?php include 'header.php'; ?>
            <main class="content">
                <h2><i class="fas fa-hand-holding-usd"></i> Gerir Pedidos de Saque</h2>
                <div class="table-container">
                    <table id="data-table">
                        <thead>
                            <tr>
                                <th>Vendedor</th>
                                <th>Valor</th>
                                <th>Chave PIX</th>
                                <th>Data do Pedido</th>
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($saques && $saques->num_rows > 0): ?>
                                <?php while($saque = $saques->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($saque['vendedor_nome']); ?></td>
                                    <td>R$ <?php echo number_format($saque['valor'], 2, ',', '.'); ?></td>
                                    <td><?php echo htmlspecialchars($saque['chave_pix']); ?></td>
                                    <td><?php echo date("d/m/Y H:i", strtotime($saque['data_pedido'])); ?></td>
                                    <td>
                                        <?php if ($saque['status'] === 'pendente'): ?>
                                            <span style="color: #f9a825; font-weight: bold;">Pendente</span>
                                        <?php else: ?>
                                            <span style="color: var(--green);">Concluído</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="actions">
                                        <?php if ($saque['status'] === 'pendente'): ?>
                                            <a href="gerenciar_saques.php?action=complete&id=<?php echo $saque['id']; ?>" onclick="return confirm('Confirma que já realizou a transferência PIX para este vendedor? Esta ação não pode ser desfeita.')" title="Marcar como Concluído" style="color: var(--green);"><i class="fas fa-check-circle"></i> Marcar como Concluído</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" style="text-align: center;">Nenhum pedido de saque no momento.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </div>
</body>
</html>