document.addEventListener('DOMContentLoaded', () => {
    const mercadoGrid = document.getElementById('mercado-grid');
    const historyList = document.getElementById('market-history-list');

    // Função para exibir notificações (toasts)
    const showToast = (title, message, type = 'success') => {
        const container = document.getElementById('toast-container');
        if (!container) {
            alert(`${title}: ${message}`); // Fallback
            return;
        }
        const icons = { success: 'fa-check-circle', error: 'fa-times-circle' };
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

    // Função para atualizar o saldo de moedas no cabeçalho
    const updateHeaderCoins = () => {
        const heroCoinsBalanceSpan = document.getElementById('header-hero-coins-balance');
        if (heroCoinsBalanceSpan) {
            fetch('get_hero_coins.php').then(res => res.json()).then(data => {
                if (data && typeof data.hero_coins !== 'undefined') {
                    heroCoinsBalanceSpan.innerHTML = `<i class="fas fa-coins"></i> <span class="coin-balance-amount">${data.hero_coins}</span>`;
                }
            });
        }
    };

    // Função para carregar os itens do mercado
    const loadMarketplace = () => {
        if (!mercadoGrid) return;
        fetch('buscar_mercado.php')
            .then(res => res.json())
            .then(data => {
                mercadoGrid.innerHTML = '';
                if (data.success && data.anuncios.length > 0) {
                    data.anuncios.forEach(item => {
                        const card = document.createElement('div');
                        card.className = 'mercado-card';

                        let actionButton;
                        if (item.is_owner) {
                            actionButton = `<button class="button remove-listing-btn" data-id="${item.anuncio_id}">Remover</button>`;
                        } else {
                            actionButton = `<button class="button buy-mercado-btn" data-id="${item.anuncio_id}">Comprar</button>`;
                        }

                        card.innerHTML = `
                            <div class="mercado-image-container"><img src="${item.imagem_url || 'https://i.imgur.com/6HTHCxL.png'}" class="mercado-image"></div>
                            <div class="mercado-info">
                                <h3 class="mercado-title">${item.nome_produto}</h3>
                                <p class="mercado-seller">Vendido por: <a href="perfil.php?id=${item.vendedor_id}">${item.vendedor_nome}</a></p>
                                <div class="mercado-footer">
                                    <span class="mercado-price"><i class="fas fa-coins"></i> ${item.preco}</span>
                                    ${actionButton}
                                </div>
                            </div>`;
                        mercadoGrid.appendChild(card);
                    });
                } else {
                    mercadoGrid.innerHTML = '<p style="text-align: center; color: var(--text-secondary);">O mercado está vazio no momento.</p>';
                }
            });
    };

    // Função para carregar o histórico de vendas com paginação
    const loadMarketHistory = (page = 1) => {
        if (!historyList) return;
        fetch(`buscar_historico_mercado.php?page=${page}`)
            .then(res => res.json())
            .then(data => {
                historyList.innerHTML = ''; // Limpa o conteúdo anterior
                if (data.success && data.historico.length > 0) {
                    data.historico.forEach(item => {
                        const historyItem = document.createElement('div');
                        historyItem.className = 'history-item';
                        historyItem.innerHTML = `
                            <div class="history-info">
                                <img src="${item.imagem_url || 'https://i.imgur.com/6HTHCxL.png'}" class="history-item-image">
                                <div class="history-details">
                                    <p><strong>${item.nome_produto}</strong></p>
                                    <p class="seller-buyer">
                                        <a href="perfil.php?id=${item.vendedor_id}">${item.vendedor_nome}</a>
                                        <i class="fas fa-long-arrow-alt-right" style="margin: 0 0.5rem;"></i>
                                        <a href="perfil.php?id=${item.comprador_id}">${item.comprador_nome}</a>
                                    </p>
                                </div>
                            </div>
                            <div class="history-price">
                                <i class="fas fa-coins"></i> ${item.preco}
                            </div>
                        `;
                        historyList.appendChild(historyItem);
                    });
                    renderHistoryPagination(data.pagination);
                } else {
                    historyList.innerHTML = '<p style="text-align: center; color: var(--text-secondary);">Ainda não há histórico de vendas.</p>';
                }
            });
    };

    // Função para renderizar os botões de paginação
    const renderHistoryPagination = (pagination) => {
        const existingPagination = document.querySelector('.history-pagination');
        if (existingPagination) {
            existingPagination.remove();
        }

        if (pagination.totalPages <= 1) return;

        const paginationContainer = document.createElement('div');
        paginationContainer.className = 'history-pagination';

        for (let i = 1; i <= pagination.totalPages; i++) {
            const button = document.createElement('button');
            button.innerText = i;
            button.className = 'pagination-btn';
            if (i === pagination.currentPage) {
                button.classList.add('active');
            }
            button.addEventListener('click', () => {
                if (i !== pagination.currentPage) {
                    loadMarketHistory(i);
                }
            });
            paginationContainer.appendChild(button);
        }
        historyList.insertAdjacentElement('afterend', paginationContainer);
    };

    // Event listener para os botões de "Comprar" e "Remover"
    mercadoGrid.addEventListener('click', e => {
        const buyButton = e.target.closest('.buy-mercado-btn');
        const removeButton = e.target.closest('.remove-listing-btn');

        if (buyButton) {
            const anuncioId = buyButton.dataset.id;
            const card = buyButton.closest('.mercado-card');
            const priceText = card.querySelector('.mercado-price').textContent.trim();
            const itemName = card.querySelector('.mercado-title').textContent.trim();
            const message = `Tem a certeza de que quer comprar "${itemName}" por ${priceText}?`;

            if (confirm(message)) {
                buyButton.disabled = true;
                buyButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

                fetch('comprar_item_mercado.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ anuncio_id: anuncioId })
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            showToast('Sucesso!', data.message);
                            loadMarketplace();
                            updateHeaderCoins();
                            loadMarketHistory(1); // Atualiza e volta para a primeira página do histórico
                        } else {
                            showToast('Erro!', data.message, 'error');
                            buyButton.disabled = false;
                            buyButton.innerText = 'Comprar';
                        }
                    });
            }
        }

        if (removeButton) {
            const anuncioId = removeButton.dataset.id;
            const message = "Tem a certeza de que quer remover o seu anúncio? O item voltará para o seu inventário.";

            if (confirm(message)) {
                removeButton.disabled = true;
                removeButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

                fetch('remover_anuncio_mercado.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ anuncio_id: anuncioId })
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            showToast('Sucesso!', data.message);
                            loadMarketplace();
                            loadMarketHistory(1); // Atualiza o histórico
                        } else {
                            showToast('Erro!', data.message, 'error');
                            removeButton.disabled = false;
                            removeButton.innerText = 'Remover';
                        }
                    });
            }
        }
    });

    // Carrega ambos ao iniciar a página
    loadMarketplace();
    loadMarketHistory(1);
});