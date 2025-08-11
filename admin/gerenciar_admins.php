<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) {
    header("location: index.php");
    exit;
}
require_once "../config.php";

// Busca todos os administradores
$result = $conexao->query("SELECT id, username FROM admin ORDER BY username ASC");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerir Administradores - Admin</title>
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
                    <h2 style="margin: 0;">Gerir Administradores</h2>
                    <a href="adicionar_admin.php" class="button" style="width: auto; height: auto; padding: 0.8rem 1.5rem; border-radius: 8px;">
                        <i class="fas fa-plus" style="margin-right: 0.5rem;"></i> Adicionar Admin
                    </a>
                </div>

                <?php if(isset($_GET['success'])): ?>
                    <p class="success-message"><?php echo htmlspecialchars($_GET['success']); ?></p>
                <?php endif; ?>
                <?php if(isset($_GET['error'])): ?>
                    <p class="error-message"><?php echo htmlspecialchars($_GET['error']); ?></p>
                <?php endif; ?>

                <div class="table-container">
                    <table id="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($result && $result->num_rows > 0): ?>
                                <?php while($admin = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $admin['id']; ?></td>
                                    <td><?php echo htmlspecialchars($admin['username']); ?></td>
                                    <td class="actions">
                                       <?php if ($admin['id'] != $_SESSION['admin_id']): // Impede que o admin se apague a si mesmo ?>
                                       <a href="excluir_admin.php?id=<?php echo $admin['id']; ?>" title="Excluir Admin" onclick="return confirm('Tem a certeza que quer excluir este administrador?');">
                                           <i class="fas fa-trash-can"></i> Excluir
                                       </a>
                                       <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" style="text-align: center;">Nenhum administrador encontrado.</td>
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