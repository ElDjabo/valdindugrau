<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: index.php");
    exit;
}
require_once "config.php";

$user_id = $_SESSION['id'];
$tem_assinatura_ativa = false;
$stmt_sub = $conexao->prepare("SELECT id FROM subscriptions WHERE user_id = ? AND status = 'active' AND expiration_date > NOW()");
$stmt_sub->bind_param("i", $user_id);
$stmt_sub->execute();
if ($stmt_sub->get_result()->num_rows > 0) {
    $tem_assinatura_ativa = true;
}
$stmt_sub->close();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <title>Análise Financeira - Hero Métodos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <style>
        .chart-card { background: var(--card-dark); padding: 2rem; border-radius: 0.75rem; margin-bottom: 2rem; border: 1px solid #444; }
        .chart-card h3 { margin-top: 0; font-size: 1.5rem; color: var(--text-light); }
    </style>
</head>
<body>
    <?php include 'menu.php'; ?>
    <main class="container">
        <h2 style="text-align: center; font-size: 2.5rem;"><i class="fas fa-chart-line"></i> Análise Financeira</h2>

        <?php if ($tem_assinatura_ativa): ?>
            <p style="text-align: center; color: var(--text-secondary); margin-top: -1rem; margin-bottom: 3rem;">
                Aprofunde-se nos seus resultados com gráficos e métricas avançadas.
            </p>
            <div class="chart-card">
                <h3>Balanço Mensal (Últimos 6 Meses)</h3>
                <div id="monthly-balance-chart"></div>
            </div>
        <?php else: ?>
            <div class="profile-section" style="text-align: center; max-width: 600px; margin: 2rem auto;">
                <i class="fas fa-lock" style="font-size: 3rem; color: var(--red);"></i>
                <h3 style="font-size: 1.8rem;">Funcionalidade Exclusiva para Assinantes</h3>
                <p>A Análise Financeira Avançada é um benefício exclusivo para os nossos assinantes VIP.</p>
                <a href="planos.php" class="button" style="width: auto; padding: 1rem 2rem; margin-top: 1.5rem;"><i class="fas fa-star"></i> Ver Planos VIP</a>
            </div>
        <?php endif; ?>
    </main>
    <footer><p>Desenvolvido por <a href="https://t.me/herometodosfree" target="_blank">Hero Métodos</a> 💜</p></footer>
    <script src="./js/menu.js"></script>
    <?php if ($tem_assinatura_ativa): ?>
        <script src="./js/analise.js"></script>
    <?php endif; ?>
</body>
</html>