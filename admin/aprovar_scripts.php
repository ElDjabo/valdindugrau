<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) {
    header("location: index.php");
    exit;
}
require_once "../config.php";

// Processa a ação de aprovar ou rejeitar
if (isset($_GET['action']) && isset($_GET['id'])) {
    $script_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    $action = $_GET['action'];
    $new_status = '';

    if ($action === 'approve') {
        $new_status = 'aprovado';
    } elseif ($action === 'reject') {
        $new_status = 'rejeitado';
    }

    if ($script_id && $new_status) {
        $stmt = $conexao->prepare("UPDATE scripts SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $script_id);
        $stmt->execute();
    }
    header("location: aprovar_scripts.php");
    exit;
}

// Busca todos os scripts pendentes de aprovação
$scripts_pendentes = $conexao->query("
    SELECT s.id, s.nome, s.descricao, s.preco, u.username as vendedor_nome
    FROM scripts s
    JOIN usuarios u ON s.vendedor_id = u.id
    WHERE s.status = 'pendente'
    ORDER BY s.data_envio ASC
");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Aprovar Scripts - Admin</title>
    <link rel="stylesheet" href="admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>
        <div class="main-container">
            <?php include 'header.php'; ?>
            <main class="content">
                <h2><i class="fas fa-check-double"></i> Aprovar Scripts Pendentes</h2>
                <div class="table-container">
                    <table id="data-table">
                        <thead>
                            <tr>
                                <th>Vendedor</th>
                                <th>Nome do Script</th>
                                <th>Preço</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($scripts_pendentes && $scripts_pendentes->num_rows > 0): ?>
                                <?php while($script = $scripts_pendentes->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($script['vendedor_nome']); ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($script['nome']); ?></strong>
                                        <p style="font-size: 0.85rem; color: var(--text-secondary);"><?php echo htmlspecialchars($script['descricao']); ?></p>
                                    </td>
                                    <td>R$ <?php echo number_format($script['preco'], 2, ',', '.'); ?></td>
                                    <td class="actions">
                                        <a href="aprovar_scripts.php?action=approve&id=<?php echo $script['id']; ?>" onclick="return confirm('Aprovar este script? Ele ficará visível na loja.')" title="Aprovar Script" style="color: var(--green);"><i class="fas fa-check-circle"></i> Aprovar</a>
                                        <a href="aprovar_scripts.php?action=reject&id=<?php echo $script['id']; ?>" onclick="return confirm('Rejeitar este script? Ele não será listado.')" title="Rejeitar Script" style="color: var(--red); margin-left: 1rem;"><i class="fas fa-times-circle"></i> Rejeitar</a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" style="text-align: center;">Nenhum script pendente de aprovação no momento.</td>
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