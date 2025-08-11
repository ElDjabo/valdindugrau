<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) {
    header("location: index.php");
    exit;
}
require_once "../config.php";
$sql = "SELECT id, nome, username, creditos FROM usuarios ORDER BY nome ASC";
$result = $conexao->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerir Hero Coins - Admin</title>
    <link rel="stylesheet" href="admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>
        <div class="main-container">
            <?php include 'header.php'; ?>
            <main class="content">
                <h2>Gerir Hero Coins dos Utilizadores</h2>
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
                                <th>Nome</th>
                                <th>Username</th>
                                <th>Hero Coins</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($result->num_rows > 0): ?>
                                <?php while($user = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($user['nome']); ?></td>
                                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                                    <td><span style="font-weight: bold; color: var(--gold);"><i class="fas fa-coins"></i> <?php echo $user['creditos']; ?></span></td>
                                    <td class="actions">
                                       <a href="editar_creditos.php?id=<?php echo $user['id']; ?>" title="Gerir Hero Coins">
                                           <i class="fas fa-edit"></i> Gerir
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