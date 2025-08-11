<?php
// Adicione estas duas linhas ANTES de session_start()
ini_set('session.cookie_domain', '.herometodos.com.br');
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: index.php");
    exit;
}
require_once "config.php";
$planos = $conexao->query("SELECT * FROM plans WHERE active = 1 ORDER BY price ASC");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <title>Planos de Assinatura - Hero Métodos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/style.css" />
    <link rel="stylesheet" href="./css/comprar_coins.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <?php include 'menu.php'; ?>
    <main class="container">
        <div class="buy-coins-container">
            <h2 id="page-title"><i class="fas fa-star"></i> Nossos Planos Exclusivos</h2>
            <p id="page-subtitle" class="subtitle">Assine um plano para ter acesso a grupos e conteúdos exclusivos no Telegram!</p>

            <div id="packages-grid" class="packages-grid">
                <?php if ($planos->num_rows > 0): ?>
                    <?php while($plano = $planos->fetch_assoc()): ?>
                        <div class="package-card" style="cursor: default;">
                            <h3 style="color: var(--primary-color-light);"><?php echo htmlspecialchars($plano['name']); ?></h3>
                            <p style="color: var(--text-secondary); flex-grow: 1;"><?php echo htmlspecialchars($plano['description']); ?></p>
                            <p class="price">R$ <?php echo number_format($plano['price'], 2, ',', '.'); ?></p>
                            <small style="color: var(--text-secondary);">/ <?php echo $plano['duration_days']; ?> dias</small>
                            <button class="button buy-button" onclick="gerarPagamentoPlano(<?php echo $plano['id']; ?>)">Assinar Agora</button>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>Nenhum plano disponível no momento.</p>
                <?php endif; ?>
            </div>

            <div id="pix-payment-area" style="display: none;">
                <h3>Realize o Pagamento via PIX</h3>
                <div class="pix-details">
                    <p>Plano: <strong id="pix-plano-nome"></strong></p>
                    <p>Valor: <strong id="pix-valor"></strong></p>
                    <div class="pix-qr-code"><img id="pix-qr-img" src="" alt="QR Code PIX"></div>
                    <div class="pix-copy-paste">
                        <input type="text" id="pix-code" value="" readonly>
                        <button class="button" onclick="copiarPix()">Copiar Código PIX</button>
                    </div>
                    <p class="instructions" id="payment-instructions" style="color: var(--gold); font-weight: bold;">
                        <i class="fas fa-spinner fa-spin"></i> Aguardando confirmação do pagamento...
                    </p>
                </div>
            </div>
        </div>
    </main>
    <footer><p>Desenvolvido por <a href="https://t.me/herometodosfree" target="_blank">Hero Métodos</a> 💜</p></footer>
    <script src="./js/menu.js"></script>
    <script>
        let statusCheckInterval;

        function copiarPix() {
            const pixCodeInput = document.getElementById('pix-code');
            pixCodeInput.select();
            document.execCommand('copy');
            alert('Código PIX copiado!');
        }
        
        function startStatusCheck(subscriptionId, planName) {
            // Limpa qualquer verificação anterior para garantir que apenas uma esteja ativa
            if (statusCheckInterval) {
                clearInterval(statusCheckInterval);
            }

            statusCheckInterval = setInterval(() => {
                fetch(`./verificar_status_assinatura.php?sub_id=${subscriptionId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'active') {
                            clearInterval(statusCheckInterval);
                            const params = new URLSearchParams({
                                sub_id: subscriptionId,
                                plan: planName
                            }).toString();
                            window.location.href = `obrigado.php?${params}`;
                        }
                    })
                    .catch(err => {
                        console.error("Erro ao verificar status:", err);
                        clearInterval(statusCheckInterval);
                    });
            }, 5000); // Verifica a cada 5 segundos
        }

        function gerarPagamentoPlano(planId) {
            const paymentArea = document.getElementById('pix-payment-area');
            const packagesGrid = document.getElementById('packages-grid');
            const pageTitle = document.getElementById('page-title');
            const pageSubtitle = document.getElementById('page-subtitle');
            const instructions = document.getElementById('payment-instructions');

            // Esconde a área de planos e mostra a de pagamento
            if (packagesGrid) packagesGrid.style.display = 'none';
            if (pageTitle) pageTitle.style.display = 'none';
            if (pageSubtitle) pageSubtitle.style.display = 'none';
            if (paymentArea) paymentArea.style.display = 'block';
            
            // Define o texto inicial enquanto carrega
            if (paymentArea) paymentArea.querySelector('h3').innerText = 'A gerar PIX...';
            if (instructions) instructions.innerHTML = '<i class="fas fa-spinner fa-spin"></i> A comunicar com o sistema de pagamento...';
            
            fetch(`./mercadoPago/createPix.php?type=plan&id=${planId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('pix-plano-nome').innerText = data.metadata.plan_name;
                        document.getElementById('pix-valor').innerText = `R$ ${parseFloat(data.transaction_amount).toFixed(2).replace('.', ',')}`;
                        document.getElementById('pix-qr-img').src = `data:image/png;base64,${data.qr_code_base64}`;
                        document.getElementById('pix-code').value = data.qr_code;
                        if (paymentArea) paymentArea.querySelector('h3').innerText = 'Realize o Pagamento via PIX';
                        if (instructions) instructions.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Aguardando confirmação do pagamento...';
                        
                        // Inicia a verificação automática do status
                        startStatusCheck(data.metadata.subscription_id, data.metadata.plan_name);
                    } else {
                        if (instructions) instructions.innerHTML = `<span style="color: var(--red);">${data.message || 'Ocorreu um erro.'}</span>`;
                    }
                })
                .catch((error) => {
                    console.error("Erro na chamada fetch:", error);
                    if (instructions) instructions.innerHTML = `<span style="color: var(--red);">Ocorreu um erro de comunicação. Verifique a consola (F12) para mais detalhes.</span>`;
                });
        }
    </script>
</body>
</html>