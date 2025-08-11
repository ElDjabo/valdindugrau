<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: index.php");
    exit;
}
require_once "config.php";

// Obter saldo atual de créditos (Hero Coins)
$stmt_creditos = $conexao->prepare("SELECT creditos FROM usuarios WHERE id = ?");
$stmt_creditos->bind_param("i", $_SESSION["id"]);
$stmt_creditos->execute();
$result_creditos = $stmt_creditos->get_result();
$user_creditos = $result_creditos->fetch_assoc();
$saldo_creditos_atual = $user_creditos['creditos'] ?? 0;
$stmt_creditos->close();

// Pacotes de Hero Coins para compra
$pacotes = [
    ["hero_coins" => 1, "valor_brl" => 0.10],
    ["hero_coins" => 10, "valor_brl" => 5.00],
    ["hero_coins" => 50, "valor_brl" => 20.00],
    ["hero_coins" => 100, "valor_brl" => 35.00],
    ["hero_coins" => 250, "valor_brl" => 75.00]
];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <title>Comprar Hero Coins - Hero Métodos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="favicon.png" type="image/png">
    <link rel="stylesheet" href="./css/style.css" />
    <link rel="stylesheet" href="./css/comprar_coins.css" />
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
                        <span id="header-hero-coins-balance" style="margin-left: 10px; font-weight: bold; color: var(--gold);">
                            <i class="fas fa-coins"></i> <?php echo $saldo_creditos_atual; ?>
                        </span>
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
                        <a href="comprar_hero_coins.php"><i class="fas fa-credit-card"></i> Comprar Hero Coins</a>
                        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Sair</a>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <main class="container">
        <div class="buy-coins-container">
            <h2><i class="fas fa-hand-holding-usd"></i> Comprar Hero Coins</h2>
            <p class="subtitle">Adquira Hero Coins para usar as calculadoras e jogos da plataforma!</p>

            <div class="coins-balance">
                Seu Saldo Atual: <span id="current-hero-coins"><?php echo $saldo_creditos_atual; ?></span> Hero Coins
            </div>

            <div class="packages-grid">
                <?php foreach ($pacotes as $index => $pacote): ?>
                    <div class="package-card" data-hero-coins="<?php echo $pacote['hero_coins']; ?>" data-valor-brl="<?php echo $pacote['valor_brl']; ?>">
                        <h3><?php echo $pacote['hero_coins']; ?> Hero Coins</h3>
                        <p class="price">R$ <?php echo number_format($pacote['valor_brl'], 2, ',', '.'); ?></p>
                        <button class="button buy-button">Comprar</button>
                    </div>
                <?php endforeach; ?>
            </div>

            <div id="pix-payment-area" style="display: none;">
                <h3>Realize o Pagamento via PIX</h3>
                <div class="pix-details">
                    <p>Valor: <span id="pix-valor"></span></p>
                    <p>Hero Coins a receber: <span id="pix-coins"></span></p>
                    <div class="pix-qr-code">
                        <img id="pix-qr-img" src="" alt="QR Code PIX">
                    </div>
                    <div class="pix-copy-paste">
                        <input type="text" id="pix-code" value="" readonly>
                        <button class="button" id="copy-pix-code-btn"><i class="fas fa-copy"></i> Copiar Código PIX</button>
                    </div>
                    <p class="instructions">Abra o aplicativo do seu banco, escolha a opção PIX Copia e Cola e cole o código acima para efetuar o pagamento.</p>
                    <p class="awaiting-payment-info">Aguardando confirmação do pagamento. O saldo será atualizado automaticamente.</p> </div>
                <button class="button cancel" id="cancel-payment-btn"><i class="fas fa-times-circle"></i> Cancelar</button>
            </div>

            <div id="purchase-message" class="message-area" style="display: none;"></div>
        </div>
    </main>
    <footer>
        <p>Desenvolvido por <a href="https://t.me/herometodosfree" target="_blank">Hero Métodos</a> 💜</p>
    </footer>
    <script src="./js/script.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const packagesGrid = document.querySelector('.packages-grid');
            const pixPaymentArea = document.getElementById('pix-payment-area');
            const pixValorSpan = document.getElementById('pix-valor');
            const pixCoinsSpan = document.getElementById('pix-coins');
            const pixQrImg = document.getElementById('pix-qr-img');
            const pixCodeInput = document.getElementById('pix-code');
            const copyPixCodeBtn = document.getElementById('copy-pix-code-btn');
            // const simulatePaymentBtn = document.getElementById('simulate-payment-btn'); // REMOVIDO
            const cancelPaymentBtn = document.getElementById('cancel-payment-btn');
            const purchaseMessageDiv = document.getElementById('purchase-message');
            const currentHeroCoinsSpan = document.getElementById('current-hero-coins');
            const userId = <?php echo json_encode($_SESSION['id']); ?>;
            const userName = <?php echo json_encode(htmlspecialchars($_SESSION['nome'])); ?>;
            const userEmail = <?php echo json_encode(htmlspecialchars($_SESSION['username'] . '@example.com')); ?>; // Email simulado ou real
            const userCpf = '00000000000'; // CPF simulado para teste. Em produção, use o CPF real do usuário!


            let selectedCoins = 0;
            let selectedValueBRL = 0;
            let currentPaymentId = null;

            // Função para exibir mensagens de compra
            function showPurchaseMessage(message, isSuccess) {
                purchaseMessageDiv.innerText = message;
                purchaseMessageDiv.className = 'message-area ' + (isSuccess ? 'success' : 'error');
                purchaseMessageDiv.style.display = 'block';
                setTimeout(() => {
                    purchaseMessageDiv.style.display = 'none';
                }, 5000);
            }

            // Ouve cliques nos botões "Comprar" para gerar o PIX
            packagesGrid.addEventListener('click', function(e) {
                if (e.target.classList.contains('buy-button')) {
                    const card = e.target.closest('.package-card');
                    selectedCoins = parseInt(card.dataset.heroCoins);
                    selectedValueBRL = parseFloat(card.dataset.valorBrl);

                    // Desabilita botões enquanto o PIX é gerado
                    packagesGrid.querySelectorAll('.buy-button').forEach(btn => btn.disabled = true);
                    showPurchaseMessage('Gerando PIX...', true);

                    // Chamar o createPix.php para gerar o PIX
                    fetch(`mercadoPago/createPix.php?value=${selectedValueBRL}&email=${userEmail}&full_name=${userName}&cpf=${userCpf}&hero_coins=${selectedCoins}&user_id=${userId}`, { // Adicionado user_id aqui
                        method: 'GET',
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Erro de rede ou servidor: ' + response.status);
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            pixValorSpan.innerText = `R$ ${selectedValueBRL.toFixed(2).replace('.', ',')}`;
                            pixCoinsSpan.innerText = selectedCoins;
                            pixQrImg.src = `data:image/png;base64,${data.qr_code_base64}`;
                            pixCodeInput.value = data.qr_code;
                            currentPaymentId = data.payment_id;

                            packagesGrid.style.display = 'none';
                            pixPaymentArea.style.display = 'block';
                            purchaseMessageDiv.style.display = 'none';
                            showPurchaseMessage('PIX gerado! Realize o pagamento.', true);
                        } else {
                            showPurchaseMessage(`Erro ao gerar PIX: ${data.message}`, false);
                            packagesGrid.style.display = 'grid';
                            pixPaymentArea.style.display = 'none';
                        }
                    })
                    .catch(error => {
                        console.error('Erro na geração do PIX:', error);
                        showPurchaseMessage('Erro na comunicação ao gerar PIX. Tente novamente. Detalhes: ' + error.message, false);
                    })
                    .finally(() => {
                        packagesGrid.querySelectorAll('.buy-button').forEach(btn => btn.disabled = false);
                    });
                }
            });

            // Copiar Código PIX
            copyPixCodeBtn.addEventListener('click', function() {
                pixCodeInput.select();
                pixCodeInput.setSelectionRange(0, 99999);
                document.execCommand('copy');
                alert('Código PIX copiado!');
            });
            
            // Cancelar Pagamento
            cancelPaymentBtn.addEventListener('click', function() {
                pixPaymentArea.style.display = 'none';
                packagesGrid.style.display = 'grid';
                showPurchaseMessage('Pagamento cancelado.', false);
            });
            
            if (typeof BalanceManager !== 'undefined' && BalanceManager.fetchHeroCoinsBalance) {
                BalanceManager.fetchHeroCoinsBalance();
            }
        });
    </script>
</body>
</html>