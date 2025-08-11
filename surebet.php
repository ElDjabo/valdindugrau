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
    <title>Calculadora de Surebet - Hero Métodos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="favicon.png" type="image/png">
    <link rel="stylesheet" href="./css/style.css" />
    <link rel="stylesheet" href="./css/surebet.css" /> 
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    
    <?php include 'menu.php'; ?>

    <main class="container">
        
        <div class="surebet-container">
            <h2><i class="fas fa-balance-scale-right"></i> Calculadora de Surebet</h2>
            
            <form id="surebet-form" onsubmit="return false;">
                <div class="input-group">
                    <label for="total-stake">Valor Total a Investir (R$)</label>
                    <input type="number" step="0.01" id="total-stake" name="total-stake" placeholder="100.00" required>
                </div>

                <div id="outcomes-container">
                    <div class="outcome-row">
                        <input type="number" step="0.01" class="odds-input" placeholder="Odd do Resultado 1" required>
                    </div>
                    <div class="outcome-row">
                        <input type="number" step="0.01" class="odds-input" placeholder="Odd do Resultado 2" required>
                    </div>
                </div>

                <div class="input-group actions" style="flex-direction: row; justify-content: start; gap: 1rem; margin-top: 1.5rem;">
                    <button type="button" id="add-outcome" class="button">Adicionar Resultado</button>
                    <button type="submit" id="calculate-btn" class="button">Calcular</button>
                </div>
            </form>

            <div id="surebet-results"></div>
        </div>

    </main>

    <footer>
        <p>Desenvolvido por <a href="https://t.me/herometodosfree" target="_blank">Hero Métodos</a> 💜</p>
    </footer>
    <script src="./js/menu.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const addOutcomeBtn = document.getElementById('add-outcome');
        const outcomesContainer = document.getElementById('outcomes-container');
        const calculateBtn = document.getElementById('calculate-btn');
        const resultsDiv = document.getElementById('surebet-results');

        addOutcomeBtn.addEventListener('click', () => {
            const outcomeCount = outcomesContainer.children.length;
            const newOutcome = document.createElement('div');
            newOutcome.className = 'outcome-row';
            newOutcome.innerHTML = `
                <input type="number" step="0.01" class="odds-input" placeholder="Odd do Resultado ${outcomeCount + 1}" required>
                <button type="button" class="remove-btn">-</button>
            `;
            outcomesContainer.appendChild(newOutcome);
        });

        outcomesContainer.addEventListener('click', (e) => {
            if (e.target.classList.contains('remove-btn')) {
                const rowToRemove = e.target.parentElement;
                rowToRemove.style.animation = 'slideIn 0.4s ease-out reverse';
                setTimeout(() => rowToRemove.remove(), 300);
            }
        });

        calculateBtn.addEventListener('click', () => {
            const totalStake = parseFloat(document.getElementById('total-stake').value);
            const oddsInputs = document.querySelectorAll('.odds-input');
            const odds = Array.from(oddsInputs).map(input => parseFloat(input.value)).filter(value => !isNaN(value) && value > 0);

            resultsDiv.innerHTML = '';

            if (isNaN(totalStake) || totalStake <= 0 || odds.length < 2) {
                resultsDiv.innerHTML = '<div class="results-content"><p class="error-message">Por favor, insira um valor total de aposta válido e pelo menos duas odds.</p></div>';
                return;
            }

            let totalImpliedProbability = 0;
            odds.forEach(odd => {
                totalImpliedProbability += (1 / odd);
            });

            let resultsHTML = '<div class="results-content"><h3>Distribuição das Apostas:</h3>';
            let totalProfit = 0;

            if (totalImpliedProbability < 1) { // Condição para Surebet
                odds.forEach((odd, index) => {
                    const individualStake = (totalStake / (totalImpliedProbability * odd));
                    resultsHTML += `
                        <div class="result-item">
                            <span>Apostar na Odd ${odd.toFixed(2)}</span>
                            <strong>R$ ${individualStake.toFixed(2)}</strong>
                        </div>`;
                    totalProfit = (individualStake * odd) - totalStake; // Profit é o mesmo para qualquer resultado
                });
                
                const roi = (totalProfit / totalStake) * 100;

                resultsHTML += `
                    <div class="results-summary profit-positive">
                        <p class="profit-title">LUCRO GARANTIDO</p>
                        <p class="profit-amount">+ R$ ${totalProfit.toFixed(2)}</p>
                        <p class="profit-roi">(${roi.toFixed(2)}% de Retorno sobre o Investimento)</p>
                    </div>`;

            } else { // Não é uma Surebet
                totalProfit = totalStake * (1 - totalImpliedProbability);
                const roi = (totalProfit / totalStake) * 100;
                resultsHTML += `
                    <div class="results-summary profit-negative">
                        <p class="profit-title">NÃO É UMA SUREBET (PREJUÍZO)</p>
                        <p class="profit-amount">- R$ ${Math.abs(totalProfit).toFixed(2)}</p>
                        <p class="profit-roi">(${roi.toFixed(2)}% de Perda sobre o Investimento)</p>
                    </div>`;
            }

            resultsHTML += '</div>';
            resultsDiv.innerHTML = resultsHTML;
        });
    });
    </script>
</body>
</html>