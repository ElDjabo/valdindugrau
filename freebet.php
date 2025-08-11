<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: index.php");
    exit;
}
require_once "config.php";

$creditos_necessarios = 1; // Custo de 1 Hero Coin por cálculo

// --- LÓGICA PARA REQUISIÇÕES AJAX (CALCULAR E DESCONTAR) ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    header('Content-Type: application/json');

    $response = ["success" => false, "message" => "Erro desconhecido."];
    $usuario_id = $_SESSION["id"];

    // Obter saldo atual de créditos
    $stmt_creditos = $conexao->prepare("SELECT creditos FROM usuarios WHERE id = ?");
    $stmt_creditos->bind_param("i", $usuario_id);
    $stmt_creditos->execute();
    $result_creditos = $stmt_creditos->get_result();
    $user_creditos = $result_creditos->fetch_assoc();
    $saldo_creditos_atual = $user_creditos['creditos'] ?? 0;
    $stmt_creditos->close();

    if ($saldo_creditos_atual < $creditos_necessarios) {
        $response = ["success" => false, "message" => "Hero Coins insuficientes! Saldo atual: " . $saldo_creditos_atual . " Hero Coins.", "saldo_atual" => $saldo_creditos_atual];
        echo json_encode($response);
        exit;
    }

    // Processar dados do formulário AJAX
    $data_json = file_get_contents("php://input");
    $data = json_decode($data_json, true);

    $freebet_amount = $data['freebet_amount'] ?? null;
    $freebet_odds = $data['freebet_odds'] ?? null;
    $counter_odds = $data['counter_odds'] ?? null;

    if (!is_numeric($freebet_amount) || $freebet_amount <= 0 || !is_numeric($freebet_odds) || $freebet_odds <= 1 || !is_numeric($counter_odds) || $counter_odds <= 1) {
        $response = ["success" => false, "message" => "Por favor, insira valores válidos para todos os campos."];
        echo json_encode($response);
        exit;
    }

    // --- Descontar 1 Hero Coin ---
    $novo_saldo = $saldo_creditos_atual - $creditos_necessarios;
    $stmt_update_creditos = $conexao->prepare("UPDATE usuarios SET creditos = ? WHERE id = ?");
    $stmt_update_creditos->bind_param("ii", $novo_saldo, $usuario_id);
    $stmt_update_creditos->execute();
    $stmt_update_creditos->close();

    // --- Lógica de cálculo Freebet (agora no PHP) ---
    $counter_stake = ($freebet_amount * ($freebet_odds - 1)) / ($counter_odds - 1 + ($freebet_odds - 1));
    $profit_if_freebet_wins = ($freebet_amount * ($freebet_odds - 1)) - $counter_stake;
    $profit_if_counter_wins = $counter_stake * ($counter_odds - 1);
    $guaranteed_profit = $profit_if_freebet_wins;

    $response = [
        "success" => true,
        "message" => "1 Hero Coin utilizada!",
        "saldo_atual" => $novo_saldo,
        "calculation_data" => [
            "counter_stake" => $counter_stake,
            "profit_if_freebet_wins" => $profit_if_freebet_wins,
            "profit_if_counter_wins" => $profit_if_counter_wins,
            "guaranteed_profit" => $guaranteed_profit
        ]
    ];

    echo json_encode($response);
    exit; // Sair após enviar a resposta JSON
}

// --- FIM DA LÓGICA AJAX ---

// --- LÓGICA DE EXIBIÇÃO DA PÁGINA (APENAS HTML NA CARGA INICIAL) ---
// Obter saldo atual de créditos para exibição na carga inicial da página
$stmt_creditos_inicial = $conexao->prepare("SELECT creditos FROM usuarios WHERE id = ?");
$stmt_creditos_inicial->bind_param("i", $_SESSION["id"]);
$stmt_creditos_inicial->execute();
$result_creditos_inicial = $stmt_creditos_inicial->get_result();
$user_creditos_inicial = $result_creditos_inicial->fetch_assoc();
$saldo_creditos_inicial = $user_creditos_inicial['creditos'] ?? 0;
$stmt_creditos_inicial->close();

$pode_calcular_inicial = ($saldo_creditos_inicial >= $creditos_necessarios);
$mensagem_creditos_inicial_php = "Você precisa de Hero Coins para usar esta calculadora. Saldo atual: " . $saldo_creditos_inicial . " Hero Coins. Efetue uma compra para continuar.";

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <title>Calculadora de Freebet - Hero Métodos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="favicon.png" type="image/png">
    <link rel="stylesheet" href="./css/style.css" />
    <link rel="stylesheet" href="./css/freebet.css" />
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
                        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Sair</a>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <main class="container">
        <div class="freebet-container">
            <h2>Calculadora de Aposta Grátis (Freebet)</h2>
            <div class="moeda-balance" style="text-align: center; margin-bottom: 1rem; font-size: 1.1rem; color: var(--text-secondary);">
                Hero Coins disponíveis: <span id="hero-coins-balance" style="font-weight: bold; color: var(--gold);"><?php echo $saldo_creditos_inicial; ?></span>
            </div>
            <div id="top-notification" class="toast-notification" style="display: none;"></div>

            <form id="freebet-form" onsubmit="return false;"> <div class="input-group">
                    <label for="freebet-amount">Valor da Aposta Grátis (R$)</label>
                    <input type="number" step="0.01" id="freebet-amount" name="freebet-amount" placeholder="50.00" required>
                </div>
                <div class="input-group">
                    <label for="freebet-odds">Odd da Aposta Grátis</label>
                    <input type="number" step="0.01" id="freebet-odds" name="freebet-odds" placeholder="3.50" required>
                </div>
                <div class="input-group">
                    <label for="counter-odds">Odd da Aposta Contra (na outra casa)</label>
                    <input type="number" step="0.01" id="counter-odds" name="counter-odds" placeholder="1.40" required>
                </div>
                <div class="input-group actions">
                    <button type="submit" id="calculate-btn" class="button" <?php echo !$pode_calcular_inicial ? 'disabled' : ''; ?>>
                        Calcular Lucro
                    </button>
                </div>
            </form>

            <div id="freebet-results">
                </div>
        </div>
    </main>
    <footer>
        <p>Desenvolvido por <a href="https://t.me/herometodosfree" target="_blank">Hero Métodos</a> 💜</p>
    </footer>
    <script src="./js/script.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('freebet-form');
        const calculateBtn = document.getElementById('calculate-btn');
        const heroCoinsBalanceSpan = document.getElementById('hero-coins-balance');
        const topNotificationDiv = document.getElementById('top-notification');
        const resultsDiv = document.getElementById('freebet-results');
        const cost = <?php echo $creditos_necessarios; ?>;

        // Função para exibir notificações no topo
        function showNotification(message, isSuccess) {
            topNotificationDiv.innerText = message;
            topNotificationDiv.className = 'toast-notification ' + (isSuccess ? 'success' : 'error');
            topNotificationDiv.style.display = 'block';
            topNotificationDiv.classList.add('show');
            setTimeout(() => {
                topNotificationDiv.classList.remove('show');
                topNotificationDiv.style.display = 'none';
            }, 5000);
        }

        function updateCalculatorState() {
            const currentCoins = parseInt(heroCoinsBalanceSpan.innerText);
            if (currentCoins >= cost) {
                calculateBtn.disabled = false;
                calculateBtn.innerText = "Calcular Lucro";
                topNotificationDiv.classList.remove('show');
                topNotificationDiv.style.display = 'none';
            } else {
                calculateBtn.disabled = true;
                calculateBtn.innerText = `Sem Hero Coins!`;
                showNotification(`Você precisa de Hero Coins. Saldo: ${currentCoins}.`, false);
            }
        }

        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                if (calculateBtn.disabled) {
                    return;
                }

                const freebetAmount = parseFloat(document.getElementById('freebet-amount').value);
                const freebetOdds = parseFloat(document.getElementById('freebet-odds').value);
                const counterOdds = parseFloat(document.getElementById('counter-odds').value);
                
                if (isNaN(freebetAmount) || freebetAmount <= 0 || isNaN(freebetOdds) || freebetOdds <= 1 || isNaN(counterOdds) || counterOdds <= 1) {
                    resultsDiv.innerHTML = '<p class="error-message">Por favor, insira valores válidos para todos os campos.</p>';
                    return;
                }

                // Desabilita o botão para evitar múltiplos cliques
                calculateBtn.disabled = true;
                calculateBtn.innerText = "Calculando...";
                resultsDiv.innerHTML = "";
                topNotificationDiv.style.display = 'none';
                topNotificationDiv.classList.remove('show');


                // Envia os dados via AJAX para o próprio ficheiro PHP
                fetch('freebet.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        freebet_amount: freebetAmount,
                        freebet_odds: freebetOdds,
                        counter_odds: counterOdds
                    })
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Erro na resposta do servidor: ' + response.statusText);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        heroCoinsBalanceSpan.innerText = data.saldo_atual;
                        showNotification(data.message, true);

                        // Gerar HTML dos resultados com base em data.calculation_data
                        const counterStake = data.calculation_data.counter_stake;
                        const profitIfFreebetWins = data.calculation_data.profit_if_freebet_wins;
                        const profitIfCounterWins = data.calculation_data.profit_if_counter_wins;
                        const guaranteedProfit = data.calculation_data.guaranteed_profit;

                        resultsDiv.innerHTML = `
                            <h3>Resultados da Operação:</h3>
                            <p>Para garantir o lucro, deve apostar <span>R$ ${counterStake.toFixed(2)}</span> na odd ${counterOdds.toFixed(2)}.</p>
                            <hr class="results-divider">
                            <h4>Cenários Possíveis:</h4>
                            <p>Se a aposta grátis ganhar: <span class="profit-positive">+R$ ${profitIfFreebetWins.toFixed(2)}</span> de lucro.</p>
                            <p>Se a aposta contra ganhar: <span class="profit-positive">+R$ ${profitIfCounterWins.toFixed(2)}</span> de lucro.</p>
                            <hr class="results-divider">
                            <p class="total-profit">Lucro garantido nesta operação: <span class="profit-positive">R$ ${guaranteedProfit.toFixed(2)}</span></p>
                        `;

                    } else {
                        heroCoinsBalanceSpan.innerText = data.saldo_atual;
                        showNotification(data.message, false);
                        resultsDiv.innerHTML = '';
                    }
                })
                .catch(error => {
                    console.error("Erro no cálculo ou comunicação:", error);
                    showNotification("Erro ao comunicar com o servidor. Tente novamente.", false);
                    resultsDiv.innerHTML = '';
                })
                .finally(() => {
                    updateCalculatorState();
                });
            });
        }
        updateCalculatorState();
    });
    </script>
</body>
</html>