<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <title>Histórico de Notificações - Hero Métodos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="favicon.png" type="image/png">
    <link rel="stylesheet" href="./css/style.css" />
    <link rel="stylesheet" href="./css/notificacoes_historico.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <?php include 'menu.php'; ?>
    <main class="container">
        <div class="notifications-history-container">
            <div class="page-header">
                <h2 class="page-title"><i class="fas fa-history"></i> Histórico de Notificações</h2>
                <button id="clear-notifications-btn" class="button cancel" style="display: none;"><i class="fas fa-check-double"></i> Marcar todas como lidas</button>
            </div>
            <p class="page-subtitle">Todas as atualizações e novidades da plataforma para você.</p>
            <div id="notifications-list">
                </div>
            <div id="pagination-container"></div>
        </div>
    </main>
    <footer>
        <p>Desenvolvido por <a href="https://t.me/herometodosfree" target="_blank">Hero Métodos</a> 💜</p>
    </footer>
    <script src="./js/script.js"></script>
    <script src="./js/menu.js"></script>
    <script src="./js/notificacoes_historico.js"></script>
</body>
</html>