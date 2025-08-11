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
    <title>Meus Orçamentos - Hero Métodos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="favicon.png" type="image/png">
    <link rel="stylesheet" href="./css/style.css" />
    <link rel="stylesheet" href="./css/orcamentos.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <?php include 'menu.php'; ?>
    <main class="container">
        <div class="orcamento-container">
            <div class="orcamento-header">
                <h2 id="form-title-orcamento"><i class="fas fa-bullseye"></i> Meus Orçamentos</h2>
            </div>
            <form id="form-orcamento" onsubmit="return false;">
                <input type="hidden" id="orcamento-id">
                <select id="categoria-orcamento" required></select>
                <input type="number" step="0.01" id="valor-orcamento" placeholder="Valor Limite (Ex: 500,00)" required>
                <button type="submit" id="btn-salvar-orcamento">Salvar Orçamento</button>
            </form>
            <div class="lista-orcamentos" id="lista-orcamentos"></div>
        </div>
    </main>
    <footer>
        <p>Desenvolvido por <a href="https://t.me/herometodosfree" target="_blank">Hero Métodos</a> 💜</p>
    </footer>
    <script src="./js/script.js"></script>
    <script src="./js/orcamentos.js"></script>
</body>
</html>