<?php
session_start();
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <title>Escolha a Caixa - Hero Métodos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="favicon.png" type="image/png">
    <link rel="stylesheet" href="./css/style.css" />
    <link rel="stylesheet" href="./css/caixa.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <div class="header-content-wrapper">
            <a href="painel.php" class="logo-link">
                <img src="https://i.imgur.com/6HTHCxL.png" alt="Logo Hero" />
            </a>
            <div class="user-info">
                <div class="user-menu-dropdown">
                    <button class="dropdown-toggle">
                        <span>Olá, <strong><?php echo htmlspecialchars($_SESSION["nome"]); ?></strong></span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="dropdown-content">
                        <a href="painel.php"><i class="fas fa-chart-line"></i> Painel</a>
                        <a href="configuracoes.php"><i class="fas fa-cog"></i> Configurações</a>
                        <a href="conquistas.php"><i class="fas fa-trophy"></i> Minhas Conquistas</a>
                        <a href="dutching.php"><i class="fas fa-calculator"></i> Calculadora Dutching</a>
                        <a href="freebet.php"><i class="fas fa-gift"></i> Calculadora Freebet</a>
                        <a href="lay_calculator.php"><i class="fas fa-hand-paper"></i> Calculadora Lay</a>
                        <a href="roleta.php"><i class="fas fa-dice"></i> Roleta da Sorte</a>
                        <a href="raspadinha.php"><i class="fas fa-ticket-alt"></i> Raspadinha</a> 
                        <a href="caixa.php"><i class="fas fa-box-open"></i> Jogo das Caixas</a> <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Sair</a>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <main class="container">
        <div class="caixa-container">
            <h2><i class="fas fa-box"></i> Escolha a Sua Caixa da Sorte!</h2>
            <p class="caixa-cost">Custo por jogada: <span id="caixa-cost-display">1 Moeda Especial</span></p>
            <div class="moeda-balance">
                Saldo de Moedas Especiais: <span id="moeda-especial-balance">0</span>
            </div>

            <div class="boxes-grid">
                </div>
            
            <button id="playAgainBtn" class="button secondary" style="display: none;">Jogar Novamente</button>

            <div id="caixa-message" class="message-area"></div>
        </div>
    </main>
    <footer>
        <p>Desenvolvido por <a href="https://t.me/herometodosfree" target="_blank">Hero Métodos</a> 💜</p>
    </footer>
    <script src="./js/script.js"></script>
    <script src="./js/games.js"></script>
</body>
</html>