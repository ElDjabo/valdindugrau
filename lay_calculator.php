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

    $back_stake = $data['back_stake'] ?? null;
    $back_odds = $data['back_odds'] ?? null;
    $lay_odds = $data['lay_odds'] ?? null;
    $commission = $data['commission'] ?? null;

    if (!is_numeric($back_stake) || $back_stake <= 0 || !is_numeric($back_odds) || $back_odds <= 1 || !is_numeric($lay_odds) || $lay_odds <= 1 || !is_numeric($commission) || $commission < 0) {
        $response = ["success" => false, "message" => "Por favor, insira valores válidos para todos os campos."];
        echo json_encode($response);
        exit;
    }
    $commission_decimal = $commission / 100;

    // --- Descontar 1 Hero Coin ---
    $novo_saldo = $saldo_creditos_atual - $creditos_necessarios;
    $stmt_update_creditos = $conexao->prepare("UPDATE usuarios SET creditos = ? WHERE id = ?");
    $stmt_update_creditos->bind_param("ii", $novo_saldo, $usuario_id);
    $stmt_update_creditos->execute();
    $stmt_update_creditos->close();

    // --- Lógica de cálculo Lay (agora no PHP) ---
    $profit_from_back = $back_stake * ($back_odds - 1);
    $lay_stake = ($back_stake + $profit_from_back) / ($lay_odds - $commission_decimal);
    $liability = $lay_stake * ($lay_odds - 1);
    $net_profit_if_back_wins = $profit_from_back - $liability;
    $net_profit_if_lay_wins = $lay_stake * (1 - $commission_decimal) - $back_stake;
    $overall_result = ($net_profit_if_back_wins + $net_profit_if_lay_wins) / 2;

    $response = [
        "success" => true,
        "message" => "1 Hero Coin utilizada!",
        "saldo_atual" => $novo_saldo,
        "calculation_data" => [
            "lay_stake" => $lay_stake,
            "liability" => $liability,
            "net_profit_if_back_wins" => $net_profit_if_back_wins,
            "net_profit_if_lay_wins" => $net_profit_if_lay_wins,
            "overall_result" => $overall_result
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
    <title>Calculadora de Lay (Aposta Contra) - Hero Métodos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="favicon.png" type="image/png">
    <link rel="stylesheet" href="./css/style.css" />
    <link rel="stylesheet" href="./css/lay.css" />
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
        <div class="lay-container">
            <h2>Calculadora de Aposta Contra (Lay)</h2>
            <div class="moeda-balance" style="text-align: center; margin-bottom: 1rem; font-size: 1.1rem; color: var(--text-secondary);">
                Hero Coins disponíveis: <span id="hero-coins-balance" style="font-weight: bold; color: var(--gold);"><?php echo $saldo_creditos_inicial; ?></span>
            </div>
            <div id="top-notification" class="toast-notification" style="display: none;"></div>

            <form id="lay-form" onsubmit="return false;"> <div class="input-group">
                    <label for="back-stake">Valor da Aposta a Favor (Back)</label>
                    <input type="number" step="0.01" id="back-stake" name="back-stake" placeholder="10.00" required>
                </div>
                <div class="input-group">
                    <label for="back-odds">Odd da Aposta a Favor (Back)</label>
                    <input type="number" step="0.01" id="back-odds" name="back-odds" placeholder="2.50" required>
                </div>
                <div class="input-group">
                    <label for="lay-odds">Odd da Aposta Contra (Lay)</label>
                    <input type="number" step="0.01" id="lay-odds" name="lay-odds" placeholder="2.55" required>
                </div>
                 <div class="input-group">
                    <label for="commission">Comissão da Bolsa (%)</label>
                    <input type="number" step="0.01" id="commission" name="commission" value="5" placeholder="5" required>
                </div>
                <div class="input-group actions">
                    <button type="submit" id="calculate-btn" class="button" <?php echo !$pode_calcular_inicial ? 'disabled' : ''; ?>>
                        Calcular
                    </button>
                </div>
            </form>

            <div id="lay-results">
                </div>
        </div>
    </main>
    <footer>
        <p>Desenvolvido por <a href="https://t.me/herometodosfree" target="_blank">Hero Métodos</a> 💜</p>
    </footer>
    <script src="./js/script.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('lay-form');
        const calculateBtn = document.getElementById('calculate-btn');
        const heroCoinsBalanceSpan = document.getElementById('hero-coins-balance');
        const topNotificationDiv = document.getElementById('top-notification');
        const resultsDiv = document.getElementById('lay-results');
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
                calculateBtn.innerText = "Calcular";
                topNotificationDiv.classList.remove('show');
                topNotificationDiv.style.display = 'none';
            } else {
                calculateBtn.disabled = true;
                calculateBtn.innerText = `Sem Hero Coins!`;
                showNotification(`Você precisa de Hero Coins. Saldo: ${currentCoins}.`, false);
            }
        }

        if (form) {
             ['back-stake', 'back-odds', 'lay-odds', 'commission'].forEach(id => {
                const inputElement = document.getElementById(id);
                if (inputElement) {
                }
            });

            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                if (calculateBtn.disabled) {
                    return;
                }

                const backStake = parseFloat(document.getElementById('back-stake').value);
                const backOdds = parseFloat(document.getElementById('back-odds').value);
                const layOdds = parseFloat(document.getElementById('lay-odds').value);
                const commission = parseFloat(document.getElementById('commission').value);
                
                if (isNaN(backStake) || backStake <= 0 || isNaN(backOdds) || backOdds <= 1 || isNaN(layOdds) || layOdds <= 1 || isNaN(commission) || commission < 0) {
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
                fetch('lay_calculator.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        back_stake: backStake,
                        back_odds: backOdds,
                        lay_odds: layOdds,
                        commission: commission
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
                        const layStake = data.calculation_data.lay_stake;
                        const liability = data.calculation_data.liability;
                        const netProfitIfBackWins = data.calculation_data.net_profit_if_back_wins;
                        const netProfitIfLayWins = data.calculation_data.net_profit_if_lay_wins;
                        const overallResult = data.calculation_data.overall_result;
                        
                        const resultClass = overallResult >= 0 ? 'profit-positive' : 'profit-negative';
                        const resultLabel = overallResult >= 0 ? 'Lucro Garantido' : 'Prejuízo Garantido';

                        resultsDiv.innerHTML = `
                            <h3>Resultados da Operação:</h3>
                            <p>Aposte Contra (Lay Stake): <span>R$ ${layStake.toFixed(2)}</span></p>
                            <p>Sua Responsabilidade (Liability): <span>R$ ${liability.toFixed(2)}</span></p>
                            <hr class="results-divider">
                            <h4>Resultado da Operação:</h4>
                            <p>Se a aposta a Favor (Back) ganhar: <strong class="${resultClass}">R$ ${netProfitIfBackWins.toFixed(2)}</strong></p>
                            <p>Se a aposta Contra (Lay) ganhar: <strong class="${resultClass}">R$ ${netProfitIfLayWins.toFixed(2)}</strong></p>
                            <hr class="results-divider">
                            <p class="total-profit">Com esta operação, você terá um <strong class="${resultClass}">${resultLabel} de R$ ${overallResult.toFixed(2)}</strong>, independentemente do resultado.</p>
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