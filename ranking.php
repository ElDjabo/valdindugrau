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
    <title>Ranking Geral - Hero Métodos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="favicon.png" type="image/png">
    <link rel="stylesheet" href="./css/style.css" />
    <link rel="stylesheet" href="./css/ranking.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    
    <?php include 'menu.php'; ?>

    <main class="container">
        <div class="ranking-page-container">
            <div class="ranking-header">
                <h2><i class="fas fa-trophy"></i> Ranking de Utilizadores</h2>
                <div class="ranking-filters">
                    <button class="filter-btn active" data-period="all">Geral</button>
                    <button class="filter-btn" data-period="daily">Diário</button>
                    <button class="filter-btn" data-period="week">Semanal</button>
                    <button class="filter-btn" data-period="month">Mensal</button>
                </div>
            </div>
            
            <div id="ranking-list-full" class="ranking-list-full">
                </div>
        </div>
    </main>
    <footer>
        <p>Desenvolvido por <a href="https://t.me/herometodosfree" target="_blank">Hero Métodos</a> 💜</p>
    </footer>
    
    <script src="./js/menu.js"></script>
    <script src="./js/ranking.js"></script>
</body>
</html>