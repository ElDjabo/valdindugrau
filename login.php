<?php
session_start();
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    header("location: painel.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Hero Métodos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="favicon.png" type="image/png">
    <link rel="stylesheet" href="./css/auth.css"> <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="auth-container">
        <header class="auth-header">
            <a href="index.php">
                <img src="https://i.imgur.com/6HTHCxL.png" alt="Logo Hero" />
            </a>
        </header>
        <main>
            <div class="login-wrapper">
                <h2>Calculadora de Ganhos</h2>
                <?php
                if (isset($_GET['error'])) {
                    echo '<p class="error-message">' . htmlspecialchars($_GET['error']) . '</p>';
                }
                if (isset($_GET['status']) && $_GET['status'] == 'success_register') {
                    echo '<p class="success-message">Registo realizado! Faça o login.</p>';
                }
                ?>
                <form action="processa_login.php" method="post" class="login-form">
                    <div class="input-group">
                        <i class="fas fa-user icon"></i>
                        <input type="text" id="username" name="username" placeholder="Nome de Usuário" required>
                    </div>
                    <div class="input-group password-group">
                        <i class="fas fa-lock icon"></i>
                        <input type="password" id="senha" name="senha" placeholder="Senha" required>
                        <i class="fas fa-eye toggle-password" id="togglePassword"></i>
                    </div>
                    <div class="input-group actions">
                        <button type="submit">Login</button>
                    </div>
                    <p class="register-link">Não tem uma conta? <a href="cadastro.php">Registe-se</a>.</p>
                </form>
            </div>
        </main>
    </div>
    <footer>
        <p>Desenvolvido por <a href="https://t.me/herometodosfree" target="_blank">Hero Métodos</a> 💜</p>
    </footer>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const togglePassword = document.querySelector('#togglePassword');
            const passwordInput = document.querySelector('#senha');
            if (togglePassword && passwordInput) {
                togglePassword.addEventListener('click', function() {
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);
                    this.classList.toggle('fa-eye-slash');
                });
            }
        });
    </script>
</body>
</html>