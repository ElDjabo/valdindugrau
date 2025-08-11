<?php
// Usa o sistema de sessão original e estável
session_start();
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: index.php");
    exit;
}
require_once "config.php";

// Cria o formatador de data moderno para os nomes dos meses
$formatter = new IntlDateFormatter('pt_BR', IntlDateFormatter::LONG, IntlDateFormatter::NONE, 'America/Sao_Paulo', IntlDateFormatter::GREGORIAN, 'MMMM');

// Lógica para carregar o tema ativo
$active_theme_css = '';
$stmt_theme = $conexao->prepare("SELECT t.css_file_url FROM usuarios u JOIN themes t ON u.active_theme_id = t.id WHERE u.id = ?");
if ($stmt_theme) {
    $stmt_theme->bind_param("i", $_SESSION['id']);
    $stmt_theme->execute();
    $theme_result = $stmt_theme->get_result()->fetch_assoc();
    if ($theme_result && file_exists($theme_result['css_file_url'])) {
        $active_theme_css = $theme_result['css_file_url'];
    }
    $stmt_theme->close();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <title>Painel - Hero Métodos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="favicon.png" type="image/png">
    
    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#8A2BE2">
    <link rel="stylesheet" href="./css/style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <?php if (!empty($active_theme_css)): ?>
        <link rel="stylesheet" href="<?php echo htmlspecialchars($active_theme_css); ?>" />
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
</head>
<body>
    <?php include 'menu.php'; ?>
      <button id="install-pwa-btn" class="button" style="display: none;">
        <i class="fas fa-download"></i> Instalar App
    </button>
    <main class="container">
        <div id="bonus-container" style="display: none; margin-bottom: 1.5rem; text-align: center;">
            <button id="claim-bonus-btn" class="button">
                <i class="fas fa-gift" style="margin-right: 0.5rem;"></i>
                Resgatar Bónus Diário (1 Hero Coin)
            </button>
            
        </div>
        <section id="global-stats">
            <div class="global-stats-card">
                <h3>Total Movimentado na Plataforma</h3>
                <p id="total-movimentado-display">R$ 0,00</p>
            </div>
        </section>
        <section id="balance">
            <div class="card today"><h3><span>Saldo do Dia</span><i class="fas fa-eye" id="toggle-focus-mode" title="Ativar Modo Foco"></i></h3><p id="todayDisplay">R$ 0,00</p></div>
            <div class="card"><h3><span>Entradas</span><i class="fas fa-arrow-up"></i></h3><p id="incomeDisplay">R$ 0,00</p></div>
            <div class="card"><h3><span>Saídas</span><i class="fas fa-arrow-down"></i></h3><p id="expenseDisplay">R$ 0,00</p></div>
            <div class="card total"><h3><span>Total</span><i class="fas fa-dollar-sign"></i></h3><p id="totalDisplay">R$ 0,00</p></div>
        </section>
        <section id="chart-section"><div class="card"><h2 class="section-title">Análise de Entradas vs. Saídas</h2><div id="chart-container"></div></div></section>
        <section id="ranking-section">
            <h2 class="ranking-title">🏆 Top 3 Utilizadores (Geral)</h2>
            <div id="ranking-list" class="card"></div>
            <a href="ranking.php" class="view-full-ranking-btn">Ver Ranking Completo</a>
        </section>
        <section id="transaction">
            <div id="filter-container" class="card">
                <form id="filter-form" onsubmit="return false;">
                    <div class="input-group"><label for="filter-date">Filtrar por Dia</label><input type="date" id="filter-date" name="date"></div>
                    <div class="input-group"><label for="filter-year">ou por Ano</label><input type="number" id="filter-year" name="year" placeholder="Ex: <?php echo date('Y'); ?>"></div>
                    <div class="input-group"><label for="filter-month">e Mês</label>
                        <select id="filter-month" name="month">
                            <option value="">Todos</option>
                            <?php for ($m=1; $m<=12; $m++): ?>
                                <option value="<?php echo $m; ?>"><?php echo ucfirst($formatter->format(mktime(0, 0, 0, $m, 1))); ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="actions"><button type="button" id="filter-button" class="button">Filtrar</button><button type="button" id="clear-filter-button" class="button cancel">Limpar</button></div>
                </form>
            </div>
            <div class="table-container"><table id="data-table"><thead><tr><th>Descrição</th><th>Valor</th><th>Data</th><th>Ações</th></tr></thead><tbody></tbody></table></div>
            <div id="pagination-container"></div>
        </section>
    </main>
    <div class="modal-overlay">
        <div class="modal">
            <h2 id="form-title">Nova Transação</h2>
            <form id="form"> 
                <input type="hidden" id="transaction-id" name="id">
                <div class="input-group"><input type="text" id="description" name="description" placeholder="Descrição" required /></div>
                <div class="input-group"><input type="number" step="0.01" id="amount" name="amount" placeholder="0,00" required /><small class="help">Use sinal de - (negativo) para despesas</small></div>
                <div class="input-group"><input type="date" id="date" name="date" required /></div>
                <div class="input-group actions"><a href="#" onclick="Modal.close()" class="button cancel">Cancelar</a><button type="submit" id="form-button">Salvar</button></div>
            </form>
        </div>
    </div>
    <div id="toast-container"></div>
    <footer><p>Desenvolvido por <a href="https://t.me/herometodosfree" target="_blank">Hero Métodos</a> 💜</p></footer>
    <script src="./js/menu.js"></script>
    <script src="./js/script.js"></script>
    <script src="./js/pwa-installer.js"></script> </body>
</html>