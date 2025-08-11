<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) {
    header("location: index.php");
    exit;
}
require_once "../config.php";
$sql = "SELECT U.id, U.nome, U.username, SUM(T.valor) as total_balance FROM usuarios U LEFT JOIN transacoes T ON U.id = T.usuario_id GROUP BY U.id, U.nome, U.username ORDER BY total_balance DESC";
$result = $conexao->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerir Utilizadores - Admin</title>
    <link rel="stylesheet" href="admin_style.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>
        <div class="main-container">
            <?php include 'header.php'; ?>
            <main class="content">
                <h2>Gerir Utilizadores</h2>
                <div class="table-container">
                    <table id="data-table">
                        <thead>
                            <tr>
                                <th>Nome</th>
                                <th>Username</th>
                                <th>Saldo Total</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($result && $result->num_rows > 0): ?>
                                <?php while($user = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($user['nome']); ?></td>
                                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                                    <td class="<?php echo ($user['total_balance'] ?? 0) >= 0 ? 'income' : 'expense'; ?>">
                                        <?php echo 'R$ ' . number_format($user['total_balance'] ?? 0, 2, ',', '.'); ?>
                                    </td>
                                    <td class="actions">
                                       <a href="editar_usuario.php?id=<?php echo $user['id']; ?>" title="Editar Utilizador">
                                           <i class="fas fa-edit"></i>
                                       </a>
                                       <a href="excluir_usuario.php?id=<?php echo $user['id']; ?>" title="Excluir Utilizador" onclick="return confirm('Tem a certeza que quer excluir este utilizador? Todas as suas transações serão apagadas permanentemente!');">
                                           <i class="fas fa-trash-can"></i>
                                       </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" style="text-align: center;">Nenhum utilizador encontrado.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </div>
    <script>
        document.getElementById('sidebar-toggle').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('collapsed');
        });
    </script>
</body>
</html>