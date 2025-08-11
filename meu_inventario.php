<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) { header("location: index.php"); exit; }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" /> <title>Minhas Compras - Hero Métodos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/style.css" />
    <link rel="stylesheet" href="./css/inventario.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <?php include 'menu.php'; ?>
    <main class="container">
        <h2 class="section-title"><i class="fas fa-box-open"></i> Minhas Compras</h2>
        <div class="inventory-grid" id="inventory-grid">
            </div>
    </main>

    <div class="modal-overlay" id="sell-item-modal-overlay">
        <div class="modal" id="sell-item-modal">
            <h2>Vender no Mercado</h2>
            <p>Defina um preço em Hero Coins para o seu item.</p>
            <div class="input-group">
                <label for="sell-price-input">Preço de Venda</label>
                <div class="price-input-wrapper">
                    <i class="fas fa-coins"></i>
                    <input type="number" id="sell-price-input" placeholder="Ex: 50" min="1">
                </div>
            </div>
            <div class="input-group actions">
                <button class="button cancel" id="cancel-sell-btn">Cancelar</button>
                <button class="button" id="confirm-sell-btn">Listar Item</button>
            </div>
        </div>
    </div>

    <div id="toast-container"></div>
    <footer><p>Desenvolvido por <a href="https://t.me/herometodosfree" target="_blank">Hero Métodos</a> 💜</p></footer>
    <script src="./js/menu.js"></script>
    <script src="./js/inventario.js"></script>
</body>
</html>