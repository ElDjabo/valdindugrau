<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) {
    header("location: index.php");
    exit;
}
require_once "../config.php";

// Busca os planos para o menu dropdown do formulário
$planos = $conexao->query("SELECT id, name FROM plans WHERE active = 1 ORDER BY name ASC");

// Busca os métodos existentes para a lista
$metodos = $conexao->query("
    SELECT m.id, m.titulo, m.resumo, p.name as plan_name
    FROM metodos m
    JOIN plans p ON m.plan_id_necessario = p.id
    ORDER BY m.data_publicacao DESC
");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerir Métodos - Admin</title>
    <link rel="stylesheet" href="admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>
        <div class="main-container">
            <?php include 'header.php'; ?>
            <main class="content">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                    <h2 style="margin: 0;"><i class="fas fa-book"></i> Gerir Métodos Exclusivos</h2>
                    <a href="editor_metodo.php" class="button">
                        <i class="fas fa-plus" style="margin-right: 0.5rem;"></i> Adicionar Novo Método
                    </a>
                </div>

                <div class="table-container">
                    <table id="data-table">
                        <thead>
                            <tr>
                                <th>Título</th>
                                <th>Plano Necessário</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($metodos && $metodos->num_rows > 0): ?>
                                <?php while($metodo = $metodos->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($metodo['titulo']); ?></strong>
                                        <p style="font-size: 0.85rem; color: var(--text-secondary);"><?php echo htmlspecialchars($metodo['resumo']); ?></p>
                                    </td>
                                    <td><?php echo htmlspecialchars($metodo['plan_name']); ?></td>
                                    <td class="actions">
                                       <a href="editor_metodo.php?id=<?php echo $metodo['id']; ?>" title="Editar"><i class="fas fa-edit"></i></a>
                                       <a href="processa_metodo.php?action=delete&id=<?php echo $metodo['id']; ?>" onclick="return confirm('Tem a certeza que quer apagar este método? Esta ação não pode ser desfeita.')" title="Apagar" style="color: var(--red);"><i class="fas fa-trash-can"></i></a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" style="text-align: center;">Nenhum método publicado ainda.</td>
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