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
    <title>Minhas Conquistas - Hero Métodos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="favicon.png" type="image/png">
    <link rel="stylesheet" href="./css/style.css" />
    <link rel="stylesheet" href="./css/conquistas.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <?php include 'menu.php'; ?>
    <main class="container">
        <div class="achievements-container">
            <h2 class="page-title"><i class="fas fa-trophy"></i> Mural de Conquistas</h2>
            <p class="page-subtitle">Aqui estão todas as medalhas que você já ganhou. Parabéns!</p>
            <div id="badges-grid" class="badges-grid">
                </div>
        </div>
    </main>
    <footer>
        <p>Desenvolvido por <a href="https://t.me/herometodosfree" target="_blank">Hero Métodos</a> 💜</p>
    </footer>
    <script src="./js/menu.js"></script>
    <script src="./js/conquistas.js"></script>
</body>
</html>