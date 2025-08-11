<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) { header("location: index.php"); exit; }

// Estas variáveis são usadas para mostrar feedback após o formulário ser submetido
$feedback_message = $_SESSION['feedback_message'] ?? null;
$feedback_type = $_SESSION['feedback_type'] ?? null;
unset($_SESSION['feedback_message'], $_SESSION['feedback_type']);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" /> <title>Personalizar Perfil - Hero Métodos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/style.css" />
    <link rel="stylesheet" href="./css/perfil.css" /> <link rel="stylesheet" href="./css/loja.css" /> </head>
<body>
    <?php include 'menu.php'; ?>
    <main class="container">
        <div id="personalize-page-container" class="profile-section">
            <p style="text-align: center; color: var(--text-secondary);">A carregar opções de personalização...</p>
        </div>
    </main>
    <div id="toast-container"></div>
    <footer><p>Desenvolvido por <a href="https://t.me/herometodosfree" target="_blank">Hero Métodos</a> 💜</p></footer>
    <script src="./js/menu.js"></script>
    <script src="./js/personalizar.js"></script>
</body>
</html>