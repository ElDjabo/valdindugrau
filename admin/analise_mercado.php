<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) { header("location: index.php"); exit; }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Análise do Mercado - Admin</title>
    <link rel="stylesheet" href="admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>
        <div class="main-container">
            <?php include 'header.php'; ?>
            <main class="content">
                <h2 style="margin-bottom: 1rem;">Análise do Mercado</h2>

                <section id="balance">
                    <div class="card"><h3><i class="fas fa-store"></i> Itens à Venda</h3><p id="stat-itens-a-venda">0</p></div>
                    <div class="card"><h3><i class="fas fa-coins"></i> Volume (24h)</h3><p id="stat-volume-24h">0</p></div>
                    <div class="card"><h3><i class="fas fa-calendar-week"></i> Volume (7d)</h3><p id="stat-volume-7d">0</p></div>
                    <div class="card total"><h3><i class="fas fa-hand-holding-usd"></i> Taxas Arrecadadas</h3><p id="stat-total-taxas">0</p></div>
                </section>

                <div class="table-container" style="margin-top: 2rem;">
                    <h3><i class="fas fa-fire"></i> Itens Mais Populares</h3>
                    <table id="popular-items-table">
                        <thead><tr><th>Item</th><th>Total de Vendas</th><th>Preço Médio</th></tr></thead>
                        <tbody></tbody>
                    </table>
                </div>

                <div class="table-container" style="margin-top: 2rem;">
                    <h3><i class="fas fa-history"></i> Histórico de Transações do Mercado</h3>
                    <table id="market-history-table">
                        <thead><tr><th>Produto</th><th>Vendedor</th><th>Comprador</th><th>Preço</th><th>Data</th></tr></thead>
                        <tbody></tbody>
                    </table>
                    <div class="pagination" id="history-pagination"></div>
                </div>

            </main>
        </div>
    </div>
    
    <script>
    document.getElementById('sidebar-toggle').addEventListener('click', function() { document.querySelector('.sidebar').classList.toggle('collapsed'); });
    
    const formatCoins = (value) => {
        return `<i class="fas fa-coins" style="color: var(--gold);"></i> ${parseInt(value).toLocaleString('pt-BR')}`;
    };

    const loadMarketData = (page = 1) => {
        fetch(`buscar_dados_mercado.php?page=${page}`)
            .then(res => res.json())
            .then(data => {
                // Preencher estatísticas
                document.getElementById('stat-itens-a-venda').innerText = data.stats.itens_a_venda;
                document.getElementById('stat-volume-24h').innerHTML = formatCoins(data.stats.volume_24h);
                document.getElementById('stat-volume-7d').innerHTML = formatCoins(data.stats.volume_7d);
                document.getElementById('stat-total-taxas').innerHTML = formatCoins(data.stats.total_taxas);

                // Preencher tabela de itens populares
                const popularBody = document.querySelector("#popular-items-table tbody");
                popularBody.innerHTML = '';
                data.populares.forEach(item => {
                    popularBody.innerHTML += `<tr><td>${item.nome}</td><td>${item.total_vendas}</td><td>${formatCoins(item.preco_medio)}</td></tr>`;
                });

                // Preencher histórico de vendas
                const historyBody = document.querySelector("#market-history-table tbody");
                historyBody.innerHTML = '';
                data.historico.vendas.forEach(venda => {
                    const dataFormatada = new Date(venda.data_venda).toLocaleDateString('pt-BR', { day: '2-digit', month: 'short', year: 'numeric' });
                    historyBody.innerHTML += `<tr><td>${venda.nome_produto}</td><td>${venda.vendedor_nome}</td><td>${venda.comprador_nome}</td><td>${formatCoins(venda.preco)}</td><td>${dataFormatada}</td></tr>`;
                });

                // Renderizar paginação do histórico
                const paginationContainer = document.getElementById('history-pagination');
                paginationContainer.innerHTML = '';
                const pagination = data.historico.pagination;
                if (pagination.totalPages > 1) {
                    for (let i = 1; i <= pagination.totalPages; i++) {
                        paginationContainer.innerHTML += `<a href="#" data-page="${i}" class="${i === pagination.currentPage ? 'active' : ''}">${i}</a>`;
                    }
                }
            });
    };

    document.getElementById('history-pagination').addEventListener('click', (e) => {
        if(e.target.tagName === 'A') {
            e.preventDefault();
            const page = e.target.dataset.page;
            loadMarketData(page);
        }
    });

    loadMarketData(1);
    </script>
</body>
</html>