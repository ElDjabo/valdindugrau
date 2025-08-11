<?php
session_start();
if (isset($_SESSION["admin_loggedin"]) && $_SESSION["admin_loggedin"] === true) {
    header("location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login do Administrador</title>
    <link rel="stylesheet" href="admin_login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="auth-container">
        <header class="auth-header">
            <img src="https://i.imgur.com/6HTHCxL.png" alt="Logo Hero" />
        </header>
        <main>
            <div class="login-wrapper">
                <h2>Painel Administrativo</h2>
                <?php if(isset($_GET['error'])) echo '<p class="error-message">'.htmlspecialchars($_GET['error']).'</p>'; ?>
                <form action="processa_login.php" method="post" class="login-form">
                    <div class="input-group">
                        <label>Utilizador</label>
                        <input type="text" name="username" required>
                    </div>
                    <div class="input-group">
                        <label>Senha</label>
                        <input type="password" name="password" required>
                    </div>
                    <div class="input-group actions">
                        <button type="submit">Entrar</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
    <script src="./admin_login.js"></script>
</body>
</html>