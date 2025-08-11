// Objeto para controlar o Modal de Confirmação Reutilizável
const ConfirmationModal = {
    modal: document.getElementById('confirmation-modal-overlay'),
    title: document.getElementById('confirmation-modal-title'),
    message: document.getElementById('confirmation-modal-message'),
    confirmBtn: document.getElementById('confirmation-confirm-btn'),
    cancelBtn: document.getElementById('confirmation-cancel-btn'),
    onConfirm: null,

    show(message, onConfirmCallback, title = 'Confirmar Ação') {
        if (!this.modal) return; // Segurança para evitar erros se o modal não existir
        this.message.innerHTML = message;
        this.title.innerText = title;
        this.onConfirm = onConfirmCallback;

        this.confirmBtn.onclick = () => this.executeConfirm();
        this.cancelBtn.onclick = () => this.hide();

        this.modal.classList.add('active');
    },

    hide() {
        if (!this.modal) return;
        this.modal.classList.remove('active');
        this.confirmBtn.onclick = null;
        this.cancelBtn.onclick = null;
    },

    executeConfirm() {
        if (typeof this.onConfirm === 'function') {
            this.onConfirm();
        }
        this.hide();
    }
};

let formSubmitListenerAdded = false;
let currentPage = 1;

const Modal = {
    modal: document.querySelector(".modal-overlay:not(#notification-modal-overlay):not(#confirmation-modal-overlay)"),
    open: () => Modal.modal.classList.add("active"),
    close: () => Modal.modal.classList.remove("active"),
};

const ChartHandler = {
    chart: null,
    init(incomes, expenses) {
        if (!document.querySelector("#chart-container")) return;
        if (this.chart) { this.chart.destroy(); }
        const options = {
            series: [incomes, Math.abs(expenses)],
            chart: { type: "donut", height: 350, fontFamily: 'Poppins, sans-serif' },
            labels: ["Entradas", "Saídas"],
            colors: ['#a955f7', '#8A2BE2'],
            theme: { monochrome: { enabled: false } },
            plotOptions: {
                pie: {
                    donut: {
                        labels: {
                            show: true,
                            name: { show: true },
                            value: {
                                show: true,
                                color: '#FFFFFF',
                                formatter: (val) => Utils.formatCurrency(val)
                            },
                            total: {
                                show: true,
                                label: "Saldo Filtrado",
                                color: '#FFFFFF',
                                formatter: () => Utils.formatCurrency(incomes + expenses)
                            }
                        }
                    }
                }
            },
            legend: { position: "bottom", labels: { colors: '#A8A8B3' } }
        };
        this.chart = new ApexCharts(document.querySelector("#chart-container"), options);
        this.chart.render();
    },
};

const Transaction = {
    masterList: [],
    remove: (id) => {
        const message = "Tem a certeza de que deseja remover esta transação?";
        ConfirmationModal.show(message, () => {
            fetch(`remover_transacao.php?id=${id}`).then(() => App.init()).catch((error) => console.error("Erro ao remover:", error));
        }, 'Remover Transação');
    },
    getIncomes: (list) => list.filter(t => t.amount > 0).reduce((sum, t) => sum + parseFloat(t.amount), 0),
    getExpenses: (list) => list.filter(t => t.amount < 0).reduce((sum, t) => sum + parseFloat(t.amount), 0),
};

const Ranking = {
    listContainer: document.querySelector("#ranking-list"),
    load: () => {
        if (!Ranking.listContainer) return;
        fetch("buscar_ranking.php?limit=3").then(res => res.json()).then(data => Ranking.render(data));
    },
    render: (data) => {
        if (!Ranking.listContainer) return;
        Ranking.listContainer.innerHTML = "";
        if (data.length === 0) { Ranking.listContainer.innerHTML = '<p class="no-ranking">Ainda não há dados.</p>'; return; }
        const ol = document.createElement("ol");
        ol.className = "ranking-ordered-list";
        data.forEach((user, index) => {
            const li = document.createElement("li");
            li.className = "ranking-item";
            let positionContent;
            if (user.foto_perfil) {
                positionContent = `<div class="ranking-avatar"><img src="${user.foto_perfil}" alt="Foto de ${user.nome}"></div>`;
            } else {
                let medal = ["🥇", "🥈", "🥉"][index] || `#${index + 1}`;
                positionContent = `<span class="ranking-position">${medal}</span>`;
            }
            li.innerHTML = `
                <a href="perfil.php?id=${user.id}" class="ranking-user-link">
                    ${positionContent}
                    <span class="ranking-name">${user.nome}</span>
                </a>
                <span class="ranking-balance">${Utils.formatCurrency(user.total_balance)}</span>`;
            ol.appendChild(li);
        });
        Ranking.listContainer.appendChild(ol);
    },
};

const DOM = {
    transactionsContainer: document.querySelector("#data-table tbody"),
    paginationContainer: document.getElementById('pagination-container'),
    totalMovimentadoDisplay: document.querySelector("#total-movimentado-display"),
    clearTransactions: () => { if (DOM.transactionsContainer) DOM.transactionsContainer.innerHTML = ""; },
    addTransaction: (transaction) => {
        const tr = document.createElement("tr");
        const isIncome = transaction.amount > 0;
        tr.innerHTML = `<td class="description">${transaction.description}</td><td class="${isIncome ? "income" : "expense"}">${Utils.formatCurrency(transaction.amount)}</td><td class="date">${transaction.date_formatted}</td><td class="actions"><i class="fas fa-edit edit-icon" onclick="Form.openModal(${transaction.id})"></i><i class="fas fa-trash-can remove-icon" onclick="Transaction.remove(${transaction.id})"></i></td>`;
        DOM.transactionsContainer.appendChild(tr);
    },
    updateFilteredBalances: (totals) => {
        document.getElementById("incomeDisplay").innerHTML = Utils.formatCurrency(totals.income);
        document.getElementById("expenseDisplay").innerHTML = Utils.formatCurrency(totals.expense);
        document.getElementById("totalDisplay").innerHTML = Utils.formatCurrency(totals.income + totals.expense);
    },
    updateDailyBalance: () => {
        const today = new Date().toISOString().slice(0, 10);
        const todayTransactions = Transaction.masterList.filter((t) => t.date_raw === today);
        const todayTotal = Transaction.getIncomes(todayTransactions) + Transaction.getExpenses(todayTransactions);
        const pToday = document.getElementById("todayDisplay");
        pToday.innerHTML = Utils.formatCurrency(todayTotal);
        pToday.classList.toggle("positive", todayTotal > 0);
        pToday.classList.toggle("negative", todayTotal < 0);
    },
    renderPage: (data) => {
        if (DOM.transactionsContainer) {
            DOM.clearTransactions();
            data.records.forEach(DOM.addTransaction);
            DOM.renderPagination(data.pagination);
        }
    },
    renderPagination: (pagination) => {
        if (!DOM.paginationContainer) return;
        DOM.paginationContainer.innerHTML = '';
        if (pagination.totalPages <= 1) return;
        for (let i = 1; i <= pagination.totalPages; i++) {
            const button = document.createElement('button');
            button.innerText = i;
            button.className = 'pagination-btn';
            if (i === pagination.currentPage) button.classList.add('active');
            button.addEventListener('click', () => { if (i !== currentPage) { currentPage = i; Filter.fetchAndRender(); } });
            DOM.paginationContainer.appendChild(button);
        }
    }
};

const Utils = {
    formatCurrency: (value) => Number(value).toLocaleString("pt-BR", { style: "currency", currency: "BRL" }),
};

const showToast = (title, message, type = 'success') => {
    const container = document.getElementById('toast-container');
    if (!container) return;
    const icons = { success: 'fa-check-circle', error: 'fa-times-circle', info: 'fa-info-circle' };
    const icon = icons[type] || 'fa-bell';
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerHTML = `<div class="toast-icon"><i class="fas ${icon}"></i></div><div class="toast-body"><h4>${title}</h4><p>${message}</p></div>`;
    container.appendChild(toast);
    setTimeout(() => toast.classList.add('show'), 100);
    setTimeout(() => {
        toast.classList.remove('show');
        toast.addEventListener('transitionend', () => toast.remove());
    }, 5000);
};

const checkForNewAchievements = () => {
    fetch('check_badges.php')
        .then(res => res.json())
        .then(newBadges => {
            if (newBadges && newBadges.length > 0) {
                newBadges.forEach(badge => {
                    showToast('Nova Conquista!', badge.name, badge.icon);
                });
            }
        });
};

const Form = {
    form: document.querySelector("#form"),
    id: document.querySelector("#transaction-id"),
    description: document.querySelector("#description"),
    amount: document.querySelector("#amount"),
    date: document.querySelector("#date"),
    title: document.querySelector("#form-title"),
    button: document.querySelector("#form-button"),
    openModal: (id = null) => {
        const transaction = Transaction.masterList.find(t => t.id === id);
        if (id && transaction) {
            Form.title.innerText = "Editar Transação";
            Form.button.innerText = "Atualizar";
            Form.id.value = transaction.id;
            Form.description.value = transaction.description;
            Form.amount.value = transaction.amount;
            Form.date.value = transaction.date_raw;
        } else {
            Form.title.innerText = "Nova Transação";
            Form.button.innerText = "Salvar";
            if (Form.form) Form.form.reset();
            Form.id.value = "";
        }
        Modal.open();
    },
    submit: (event) => {
        event.preventDefault();
        const url = Form.id.value ? "atualizar_transacao.php" : "salvar_transacao.php";
        const transactionData = { id: Form.id.value, description: Form.description.value, amount: Form.amount.value, date: Form.date.value };
        fetch(url, { method: "POST", headers: { "Content-Type": "application/json" }, body: JSON.stringify(transactionData) })
            .then(res => res.json())
            .then(data => {
                if (!data.error) {
                    Modal.close();
                    App.init();
                    checkForNewAchievements();
                } else {
                    throw new Error(data.error);
                }
            })
            .catch(error => alert("Erro: " + error.message));
    }
};

const App = {
    init: () => {
        Filter.fetchAndRender();
        Ranking.load();
        fetch("get_global_stats.php").then(res => res.json()).then(stats => {
            if (DOM.totalMovimentadoDisplay) DOM.totalMovimentadoDisplay.innerHTML = Utils.formatCurrency(stats.total_movimentado);
        });
    },
};

const Filter = {
    dateInput: document.getElementById("filter-date"),
    yearInput: document.getElementById("filter-year"),
    monthInput: document.getElementById("filter-month"),
    exportButton: document.getElementById("export-csv-button"), // Nova referência
    setup: () => {
        if (document.getElementById("filter-form")) {
            document.getElementById("filter-button").addEventListener("click", () => { currentPage = 1; Filter.fetchAndRender(); });
            document.getElementById("clear-filter-button").addEventListener("click", () => {
                if (Filter.dateInput) Filter.dateInput.value = "";
                if (Filter.yearInput) Filter.yearInput.value = "";
                if (Filter.monthInput) Filter.monthInput.value = "";
                currentPage = 1;
                Filter.fetchAndRender();
            });

            // ### LÓGICA DO BOTÃO EXPORTAR RESTAURADA ###
            if (Filter.exportButton) {
                Filter.exportButton.addEventListener("click", () => {
                    const date = Filter.dateInput.value;
                    const year = Filter.yearInput.value;
                    const month = Filter.monthInput.value;
                    const url = `exportar_csv.php?date=${date}&year=${year}&month=${month}`;
                    window.location.href = url; // Redireciona para o URL de exportação
                });
            }
            // #########################################
        }
    },
    fetchAndRender: () => {
        const date = Filter.dateInput.value, year = Filter.yearInput.value, month = Filter.monthInput.value;
        const url = `buscar_transacoes.php?page=${currentPage}&date=${date}&year=${year}&month=${month}`;
        fetch(url).then(res => res.json()).then(data => {
            Transaction.masterList = data.records;
            DOM.renderPage(data);
            DOM.updateFilteredBalances(data.totals);
            ChartHandler.init(data.totals.income, data.totals.expense);
            DOM.updateDailyBalance();
        });
    }
};

document.addEventListener("DOMContentLoaded", () => {
    if (document.querySelector("#data-table")) {
        App.init();
        Filter.setup();

        const bonusContainer = document.getElementById('bonus-container');
        const claimBonusBtn = document.getElementById('claim-bonus-btn');

        const checkBonusEligibility = () => {
            if (!claimBonusBtn) return;
            fetch('bonus_diario.php')
                .then(res => res.json())
                .then(data => {
                    if (data.eligible) {
                        bonusContainer.style.display = 'block';
                    }
                });
        };

        const claimDailyBonus = () => {
            claimBonusBtn.disabled = true;
            claimBonusBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Resgatando...';
            fetch('bonus_diario.php', { method: 'POST' })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        showToast('Bónus Resgatado!', data.message, 'success');
                        bonusContainer.style.display = 'none';
                        const heroCoinsBalanceSpan = document.getElementById('header-hero-coins-balance');
                        if (heroCoinsBalanceSpan) {
                            fetch('get_hero_coins.php').then(res => res.json()).then(balanceData => {
                                if (balanceData && !balanceData.error) {
                                    heroCoinsBalanceSpan.innerHTML = `<i class="fas fa-coins"></i> ${balanceData.hero_coins}`;
                                }
                            });
                        }
                    } else {
                        showToast('Ops!', data.message, 'error');
                        bonusContainer.style.display = 'none';
                    }
                });
        };

        if (claimBonusBtn) {
            claimBonusBtn.addEventListener('click', claimDailyBonus);
        }
        checkBonusEligibility();

        if (Form.form && !formSubmitListenerAdded) {
            Form.form.addEventListener("submit", Form.submit);
            formSubmitListenerAdded = true;
        }
        const addTransactionHeaderBtn = document.querySelector("#add-transaction-header-btn");
        if (addTransactionHeaderBtn) {
            addTransactionHeaderBtn.addEventListener("click", () => Form.openModal());
        }
        const focusButton = document.getElementById("toggle-focus-mode");
        if (focusButton) {
            focusButton.addEventListener("click", () => document.getElementById("balance").classList.toggle("focus-mode"));
        }
    }
});