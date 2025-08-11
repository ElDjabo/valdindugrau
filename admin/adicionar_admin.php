<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) {
    header("location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Adicionar Administrador - Admin</title>
    <link rel="stylesheet" href="admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>
        <div class="main-container">
            <?php include 'header.php'; ?>
            <main class="content">
                <div class="form-wrapper">
                    <h2>Adicionar Novo Administrador</h2>
                    <form action="processa_add_admin.php" method="post" class="login-form">
                        <div class="input-group">
                            <label>Username</label>
                            <input type="text" name="username" required>
                        </div>
                        <div class="input-group">
                            <label>Senha</label>
                            <input type="password" name="password" required>
                        </div>
                        <div class="input-group actions">
                            <a href="gerenciar_admins.php" class="button cancel">Cancelar</a>
                            <button type="submit" class="button">Adicionar</button>
                        </div>
                    </form>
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