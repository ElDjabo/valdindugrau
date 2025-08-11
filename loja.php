<?php
// Adicione estas duas linhas ANTES de session_start()
ini_set('session.cookie_domain', '.herometodos.com.br');
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) { header("location: index.php"); exit; }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" /> <title>Loja - Hero Métodos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/style.css" />
    <link rel="stylesheet" href="./css/loja.css" />
    <link rel="stylesheet" href="./css/perfil.css" /> <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <?php include 'menu.php'; ?>
    <main class="container">
        <h2 class="section-title"><i class="fas-solid fa-gem"></i> Emblemas de Perfil</h2>
        <div class="badges-grid" id="badge-shop-grid">
            </div>

        <hr style="border-color: #444; margin: 3rem 0;">

        <h2 class="section-title"><i class="fas fa-store"></i> Loja de Itens</h2>
        <div class="shop-grid" id="shop-grid">
            </div>
    </main>
    
    <div id="toast-container"></div>

    <footer><p>Desenvolvido por <a href="https://t.me/herometodosfree" target="_blank">Hero Métodos</a> 💜</p></footer>
    <script src="./js/script.js"></script>
    <script src="./js/menu.js"></script>
    <script src="./js/loja.js"></script> </body>
</html>