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
    <title>Calculadora de Dutching - Hero Métodos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="favicon.png" type="image/png">
    <link rel="stylesheet" href="./css/style.css" />
    <link rel="stylesheet" href="./css/dutching.css" /> 
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    
    <?php include 'menu.php'; ?>

    <main class="container">
        
        <div class="dutching-container">
            <h2><i class="fas fa-calculator"></i> Calculadora de Dutching</h2>
            
            <form id="dutching-form" onsubmit="return false;">
                <div class="input-group">
                    <label for="total-stake">Valor Total a Apostar (R$)</label>
                    <input type="number" step="0.01" id="total-stake" name="total-stake" placeholder="100.00" required>
                </div>

                <div id="selections-container">
                    <div class="selection-row">
                        <input type="number" step="0.01" class="odds-input" name="odds-input[]" placeholder="Odd da seleção 1" required>
                    </div>
                    <div class="selection-row">
                        <input type="number" step="0.01" class="odds-input" name="odds-input[]" placeholder="Odd da seleção 2" required>
                    </div>
                </div>

                <div class="input-group actions" style="flex-direction: row; justify-content: start; gap: 1rem;">
                    <button type="button" id="add-selection" class="button">Adicionar Seleção</button>
                    <button type="submit" id="calculate-btn" class="button">Calcular</button>
                </div>
            </form>

            <div id="dutching-results">
                <div class="results-placeholder">
                    <i class="fas fa-lightbulb"></i>
                    <p>Insira as odds e o valor total para ver os resultados aqui.</p>
                </div>
            </div>
        </div>

    </main>

    <footer>
        <p>Desenvolvido por <a href="https://t.me/herometodosfree" target="_blank">Hero Métodos</a> 💜</p>
    </footer>
    <script src="./js/menu.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const addSelectionBtn = document.getElementById('add-selection');
        const selectionsContainer = document.getElementById('selections-container');
        const calculateBtn = document.getElementById('calculate-btn');
        const resultsDiv = document.getElementById('dutching-results');

        if(addSelectionBtn) {
            addSelectionBtn.addEventListener('click', function() {
                const selectionCount = selectionsContainer.children.length;
                const newSelection = document.createElement('div');
                newSelection.className = 'selection-row';
                newSelection.innerHTML = `
                    <input type="number" step="0.01" class="odds-input" name="odds-input[]" placeholder="Odd da seleção ${selectionCount + 1}" required>
                    <button type="button" class="remove-btn">-</button>
                `;
                selectionsContainer.appendChild(newSelection);
            });

            selectionsContainer.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-btn')) {
                    const rowToRemove = e.target.parentElement;
                    rowToRemove.style.animation = 'slideIn 0.4s ease-out reverse';
                    setTimeout(() => {
                        rowToRemove.remove();
                    }, 300);
                }
            });

            calculateBtn.addEventListener('click', function() {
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
                    totalImpliedProbability += (1 / odd) * 100;
                });

                let resultsHTML = '<div class="results-content"><h3>Distribuição das Apostas:</h3>';
                let totalProfit = 0;

                odds.forEach((odd, index) => {
                    const impliedProbability = (1 / odd) * 100;
                    const individualStake = (impliedProbability / totalImpliedProbability) * totalStake;
                    const potentialReturn = individualStake * odd;
                    totalProfit = potentialReturn - totalStake;
                    
                    resultsHTML += `
                        <div class="result-item">
                            <span>Aposta na Seleção ${index + 1} (Odd ${odd.toFixed(2)})</span>
                            <strong>R$ ${individualStake.toFixed(2)}</strong>
                        </div>`;
                });

                const profitColorClass = totalProfit >= 0 ? 'profit-positive' : 'profit-negative';
                const profitSign = totalProfit >= 0 ? '+' : '';
                
                resultsHTML += `
                    <div class="results-summary">
                        <p><span>Book Total (Overround):</span> <strong>${totalImpliedProbability.toFixed(2)}%</strong></p>
                        <p><span>Lucro/Prejuízo Potencial:</span> <strong class="${profitColorClass}">${profitSign}R$ ${totalProfit.toFixed(2)}</strong></p>
                    </div></div>`;

                resultsDiv.innerHTML = resultsHTML;
            });
        }
    });
    </script>
</body>
</html>