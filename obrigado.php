<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: index.php");
    exit;
}
require_once "config.php";

$subscription_id = filter_input(INPUT_GET, 'sub_id', FILTER_VALIDATE_INT);
$plan_name = isset($_GET['plan']) ? htmlspecialchars($_GET['plan'], ENT_QUOTES, 'UTF-8') : null;

if (!$subscription_id || !$plan_name) {
    header("location: planos.php");
    exit;
}

$stmt = $conexao->prepare("SELECT invite_link_claimed FROM subscriptions WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $subscription_id, $_SESSION['id']);
$stmt->execute();
$subscription = $stmt->get_result()->fetch_assoc();
$link_ja_reivindicado = ($subscription && $subscription['invite_link_claimed'] == 1);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagamento Confirmado! - Hero Métodos</title>
    
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="css/comprar_coins.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    </head>
<body>
    <?php include 'menu.php'; ?>
    <main class="container">
        <div class="buy-coins-container" style="text-align: center;">
            <i class="fas fa-check-circle" style="font-size: 4rem; color: var(--green); margin-bottom: 1.5rem;"></i>
            <h2>Pagamento Aprovado!</h2>
            <p class="subtitle">Bem-vindo(a) ao plano <strong><?php echo $plan_name; ?></strong>!</p>
            
            <p style="color: var(--text-secondary); max-width: 500px; margin: 0 auto 2rem auto;">
                <?php if ($link_ja_reivindicado): ?>
                    O seu acesso ao grupo exclusivo já foi liberado. Verifique a mensagem que enviámos para o seu chat com o nosso bot no Telegram.
                <?php else: ?>
                    O seu acesso ao grupo exclusivo do Telegram está liberado. Use o botão abaixo para entrar. O link é de uso único e também foi enviado para o seu chat com o nosso bot.
                <?php endif; ?>
            </p>

            <?php if ($link_ja_reivindicado): ?>
                <button disabled class="button" style="width: auto; padding: 1rem 2rem; font-size: 1.2rem; background-color: #6c757d; cursor: not-allowed;">
                    <i class="fas fa-check" style="margin-right: 0.5rem;"></i> Link Utilizado
                </button>
            <?php else: ?>
                <a href="redirecionar_telegram.php?sub_id=<?php echo $subscription_id; ?>" target="_blank" id="join-group-btn" class="button" style="width: auto; padding: 1rem 2rem; font-size: 1.2rem;">
                    <i class="fab fa-telegram-plane" style="margin-right: 0.5rem;"></i> Entrar no Grupo VIP
                </a>
            <?php endif; ?>
        </div>
    </main>
    <footer><p>Desenvolvido por <a href="https://t.me/herometodosfree" target="_blank">Hero Métodos</a> 💜</p></footer>
    <script src="js/menu.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const joinButton = document.getElementById('join-group-btn');
            if (joinButton) {
                joinButton.addEventListener('click', function() {
                    this.style.pointerEvents = 'none';
                    this.style.backgroundColor = '#6c757d';
                    this.innerHTML = '<i class="fas fa-check" style="margin-right: 0.5rem;"></i> Link Utilizado';
                });
            }
        });
    </script>
</body>
</html>