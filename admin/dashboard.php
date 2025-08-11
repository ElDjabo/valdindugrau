<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) { header("location: index.php"); exit; }
require_once "../config.php";

// --- MÉTRICAS PRINCIPAIS (KPIs) ---

// 1. Receita Total (Apenas de assinaturas ativas)
$receita_query = $conexao->query("SELECT SUM(p.price) as total_revenue FROM subscriptions s JOIN plans p ON s.plan_id = p.id WHERE s.status = 'active'");
$total_revenue = $receita_query->fetch_assoc()['total_revenue'] ?? 0;

// 2. Assinantes Ativos
$assinantes_ativos_query = $conexao->query("SELECT COUNT(id) as count FROM subscriptions WHERE status = 'active'");
$active_subscribers = $assinantes_ativos_query->fetch_assoc()['count'];

// 3. Novos Assinantes este Mês
$novos_assinantes_query = $conexao->query("SELECT COUNT(id) as count FROM subscriptions WHERE MONTH(start_date) = MONTH(CURDATE()) AND YEAR(start_date) = YEAR(CURDATE()) AND status = 'active'");
$new_subscribers_month = $novos_assinantes_query->fetch_assoc()['count'];

// 4. Plano Mais Popular
$plano_popular_query = $conexao->query("SELECT p.name, COUNT(s.id) as count FROM subscriptions s JOIN plans p ON s.plan_id = p.id GROUP BY p.name ORDER BY count DESC LIMIT 1");
$popular_plan = $plano_popular_query->fetch_assoc();

// --- DADOS PARA O GRÁFICO (NOVOS ASSINANTES NOS ÚLTIMOS 7 DIAS) ---
$chart_labels = [];
$chart_values = [];
$date_range = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $date_range[$date] = 0; // Inicializa todos os dias com 0
}
$seven_days_ago = date('Y-m-d', strtotime('-6 days'));
$chart_data_query = $conexao->query("SELECT DATE(start_date) as dia, COUNT(id) as total FROM subscriptions WHERE start_date >= '$seven_days_ago' AND status = 'active' GROUP BY DATE(start_date)");
if($chart_data_query) {
    while($row = $chart_data_query->fetch_assoc()) {
        $date_range[$row['dia']] = $row['total'];
    }
}
foreach ($date_range as $dia => $total) {
    $chart_labels[] = date('d/m', strtotime($dia));
    $chart_values[] = $total;
}

// --- FEED DE ATIVIDADE RECENTE ---
$feed_items = [];
$feed_query = $conexao->query("(SELECT u.username as info1, p.name as info2, s.start_date as date, 'new_subscription' as type FROM subscriptions s JOIN usuarios u ON s.user_id = u.id JOIN plans p ON s.plan_id = p.id ORDER BY s.start_date DESC LIMIT 5) UNION (SELECT username as info1, '' as info2, data_registo as date, 'new_user' as type FROM usuarios ORDER BY data_registo DESC LIMIT 5) ORDER BY date DESC LIMIT 5");
if($feed_query) {
    while($item = $feed_query->fetch_assoc()){ $feed_items[] = $item; }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8"> <title>Dashboard - Painel Admin</title>
    <link rel="stylesheet" href="admin_style.css"> <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>
        <div class="main-container">
            <?php include 'header.php'; ?>
            <main class="content">
                <h2><i class="fas fa-chart-pie"></i> Dashboard de Assinaturas</h2>
                <section id="balance">
                    <a href="gerenciar_assinaturas.php" class="card total">
                        <h3><i class="fas fa-dollar-sign"></i> Receita (Assinaturas Ativas)</h3>
                        <p><?php echo 'R$ ' . number_format($total_revenue, 2, ',', '.'); ?></p>
                    </a>
                    <a href="gerenciar_assinaturas.php?status=active" class="card">
                        <h3><i class="fas fa-user-check"></i> Assinantes Ativos</h3>
                        <p><?php echo $active_subscribers; ?></p>
                    </a>
                    <div class="card">
                        <h3><i class="fas fa-calendar-plus"></i> Novos Assinantes (Mês)</h3>
                        <p><?php echo $new_subscribers_month; ?></p>
                    </div>
                    <div class="card">
                        <h3><i class="fas fa-star"></i> Plano Mais Popular</h3>
                        <p style="font-size: 1.5rem;"><?php echo $popular_plan ? htmlspecialchars($popular_plan['name']) : 'N/A'; ?></p>
                    </div>
                </section>

                <div class="chart-card" style="margin-top: 2rem;">
                    <h3><i class="fas fa-chart-bar"></i> Novas Assinaturas (Últimos 7 Dias)</h3>
                    <div id="subscriptions-chart"></div>
                </div>

                <div class="table-container" style="margin-top: 2rem;">
                    <h3><i class="fas fa-history"></i> Atividade Recente na Plataforma</h3>
                    <table id="data-table">
                        <tbody>
                            <?php if (empty($feed_items)): ?>
                                <tr><td>Nenhuma atividade recente.</td></tr>
                            <?php else: ?>
                                <?php foreach ($feed_items as $item): ?>
                                    <tr>
                                        <td>
                                            <?php 
                                                $date = new DateTime($item['date']); $now = new DateTime(); $interval = $now->diff($date);
                                                if ($interval->d > 1) { $time_ago = $interval->format('%d dias atrás'); } 
                                                elseif ($interval->d == 1) { $time_ago = 'Ontem'; }
                                                elseif ($interval->h > 0) { $time_ago = $interval->format('%h horas atrás'); } 
                                                else { $time_ago = $interval->format('%i minutos atrás'); }

                                                if ($item['type'] === 'new_subscription'): ?>
                                                    <i class="fas fa-star" style="color: var(--gold);"></i> <strong><?php echo htmlspecialchars($item['info1']); ?></strong> assinou o plano <strong><?php echo htmlspecialchars($item['info2']); ?></strong>.
                                                <?php elseif ($item['type'] === 'new_user'): ?>
                                                    <i class="fas fa-user-plus" style="color: var(--primary-color-light);"></i> Novo utilizador registado: <strong><?php echo htmlspecialchars($item['info1']); ?></strong>.
                                                <?php endif; ?>
                                        </td>
                                        <td style="text-align: right; color: var(--text-secondary);"><?php echo $time_ago; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php include 'footer.php'; ?>
            </main>
        </div>
    </div>
    <script>
        document.getElementById('sidebar-toggle').addEventListener('click', function() { document.querySelector('.sidebar').classList.toggle('collapsed'); });
        
        var options = {
          series: [{ name: 'Novos Assinantes', data: <?php echo json_encode($chart_values); ?> }],
          chart: { height: 350, type: 'bar', foreColor: '#E1E1E6', toolbar: { show: false } },
          plotOptions: { bar: { borderRadius: 5, dataLabels: { position: 'top' } } },
          dataLabels: { enabled: true, offsetY: -20, style: { fontSize: '12px', colors: ["#fff"] } },
          xaxis: { categories: <?php echo json_encode($chart_labels); ?> },
          yaxis: { labels: { formatter: (val) => val.toFixed(0) } },
          fill: { colors: ['#8A2BE2'] },
          tooltip: { theme: 'dark', y: { formatter: (val) => val + " assinante(s)" } },
          grid: { borderColor: '#555', strokeDashArray: 4 }
        };
        var chart = new ApexCharts(document.querySelector("#subscriptions-chart"), options);
        chart.render();
    </script>
</body>
</html>