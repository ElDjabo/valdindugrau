document.addEventListener('DOMContentLoaded', () => {
    const monthlyBalanceChartContainer = document.getElementById('monthly-balance-chart');
    if (!monthlyBalanceChartContainer) return;

    const formatCurrency = (value) => {
        return Number(value).toLocaleString("pt-BR", { style: "currency", currency: "BRL" });
    };

    const renderMonthlyBalanceChart = (data) => {
        const options = {
            series: [{
                name: 'Entradas',
                type: 'column',
                data: data.map(d => d.income)
            }, {
                name: 'Saídas',
                type: 'column',
                data: data.map(d => d.expense)
            }, {
                name: 'Balanço',
                type: 'line',
                data: data.map(d => d.balance)
            }],
            chart: {
                height: 350,
                type: 'line',
                stacked: false,
                foreColor: '#A8A8B3',
                toolbar: { show: false }
            },
            stroke: {
                width: [0, 0, 3],
                curve: 'smooth'
            },
            xaxis: {
                categories: data.map(d => d.month),
            },
            yaxis: [{
                title: { text: 'Entradas / Saídas (R$)', },
            }, {
                opposite: true,
                title: { text: 'Balanço (R$)' }
            }],
            fill: {
                opacity: [0.85, 0.85, 1],
                colors: ['#49aa26', '#e92929', '#8A2BE2']
            },
            tooltip: {
                theme: 'dark',
                shared: true,
                intersect: false,
                y: {
                    formatter: (val) => formatCurrency(val)
                }
            },
            grid: { borderColor: '#444' },
            legend: { position: 'top', horizontalAlign: 'left' }
        };

        const chart = new ApexCharts(monthlyBalanceChartContainer, options);
        chart.render();
    };

    const loadAnalysisData = () => {
        monthlyBalanceChartContainer.innerHTML = '<p style="text-align: center; color: var(--text-secondary);">A carregar dados...</p>';
        fetch('buscar_dados_analise.php')
            .then(res => {
                if (!res.ok) {
                    throw new Error(`O servidor respondeu com um erro: ${res.status}`);
                }
                return res.json();
            })
            .then(response => {
                if (response.success && response.data.monthly_summary) {
                    monthlyBalanceChartContainer.innerHTML = ''; // Limpa a mensagem de "a carregar"
                    renderMonthlyBalanceChart(response.data.monthly_summary);
                } else {
                    monthlyBalanceChartContainer.innerHTML = `<p style="color:var(--red);">${response.message || 'Não foi possível carregar os dados.'}</p>`;
                }
            })
            .catch(error => {
                monthlyBalanceChartContainer.innerHTML = `<p style="color:var(--red);">Ocorreu um erro de comunicação. Verifique a consola (F12) para mais detalhes.</p>`;
                console.error('Erro detalhado:', error);
            });
    };

    loadAnalysisData();
});