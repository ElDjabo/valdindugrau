<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) { header("location: index.php"); exit; }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" /> <title>Mercado - Hero Métodos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/style.css" />
    <link rel="stylesheet" href="./css/mercado.css" /> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <?php include 'menu.php'; ?>
    <main class="container">
        <div class="mercado-header">
            <h2><i class="fas fa-exchange-alt"></i> Mercado de Utilizadores</h2>
            <p>Compre e venda itens e emblemas com outros utilizadores usando Hero Coins.</p>
        </div>
        <div class="mercado-grid" id="mercado-grid">
            </div>

        <div class="history-section">
            <h3 class="section-title"><i class="fas fa-history"></i> Vendas Recentes</h3>
            <div class="history-list" id="market-history-list">
                </div>
        </div>

    </main>
    <div id="toast-container"></div>
    <footer><p>Desenvolvido por <a href="https://t.me/herometodosfree" target="_blank">Hero Métodos</a> 💜</p></footer>
    <script src="./js/script.js"></script>
    <script src="./js/menu.js"></script>
    <script src="./js/mercado.js"></script>
</body>
</html>