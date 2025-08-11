document.addEventListener('DOMContentLoaded', () => {
    const inventoryGrid = document.getElementById('inventory-grid');
    // Referências para o novo modal
    const sellModalOverlay = document.getElementById('sell-item-modal-overlay');
    const sellModal = document.getElementById('sell-item-modal');
    const priceInput = document.getElementById('sell-price-input');

    let inventarioIdToSell = null;

    const showToast = (title, message, type = 'success') => {
        const container = document.getElementById('toast-container');
        if (!container) {
            alert(`${title}: ${message}`);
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

    // Funções para controlar o modal
    const openSellModal = (inventarioId) => {
        inventarioIdToSell = inventarioId;
        priceInput.value = '';
        sellModalOverlay.classList.add('active');
        priceInput.focus(); // Foca no campo de preço automaticamente
    };
    const closeSellModal = () => {
        inventarioIdToSell = null;
        sellModalOverlay.classList.remove('active');
    };

    const loadInventory = () => {
        fetch('buscar_inventario.php').then(res => res.json()).then(items => {
            inventoryGrid.innerHTML = '';
            if (items.length === 0) {
                inventoryGrid.innerHTML = '<p style="text-align: center; color: var(--text-secondary);">Você ainda não comprou nenhum item na loja.</p>';
                return;
            }
            items.forEach(item => {
                const card = document.createElement('div');
                card.className = 'inventory-card';

                let contentHTML = '<p>Este item não possui conteúdo digital.</p>';
                if (item.conteudo_tipo && item.conteudo_valor) {
                    switch (item.conteudo_tipo) {
                        case 'link':
                        case 'video':
                        case 'arquivo':
                            contentHTML = `<h4>Acesse o seu conteúdo:</h4><div class="content-value"><a href="${item.conteudo_valor}" target="_blank">${item.conteudo_valor}</a></div>`;
                            break;
                        case 'texto':
                            contentHTML = `<h4>Seu conteúdo:</h4><div class="content-value">${item.conteudo_valor}</div>`;
                            break;
                    }
                }

                card.innerHTML = `
                    <div class="inventory-image" style="background-image: url('${item.imagem_url || 'https://i.imgur.com/6HTHCxL.png'}')"></div>
                    <div class="inventory-info">
                        <h3>${item.nome}</h3>
                        <p>${item.descricao}</p>
                    </div>
                    <div class="inventory-content">
                        ${contentHTML}
                    </div>
                    <div class="inventory-actions">
                        <button class="button sell-item-btn" data-inventory-id="${item.inventario_id}">
                            <i class="fas fa-store"></i> Vender no Mercado
                        </button>
                    </div>
                `;
                inventoryGrid.appendChild(card);
            });
        });
    };

    // Event listener para abrir o modal
    inventoryGrid.addEventListener('click', (e) => {
        const sellButton = e.target.closest('.sell-item-btn');
        if (sellButton) {
            const inventarioId = sellButton.dataset.inventoryId;
            openSellModal(inventarioId);
        }
    });

    // Event listeners dos botões do modal
    if (sellModal) {
        sellModal.querySelector('#cancel-sell-btn').addEventListener('click', closeSellModal);
        sellModal.querySelector('#confirm-sell-btn').addEventListener('click', () => {
            const price = priceInput.value;

            if (price !== null && price.trim() !== '' && !isNaN(price) && parseInt(price) > 0) {
                const precoInt = parseInt(price);

                // Desabilita o botão para evitar múltiplos cliques
                const confirmBtn = sellModal.querySelector('#confirm-sell-btn');
                confirmBtn.disabled = true;
                confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Listando...';

                fetch('listar_item_mercado.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ inventario_id: inventarioIdToSell, preco: precoInt })
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            showToast('Sucesso!', data.message);
                            closeSellModal();
                            loadInventory(); // Recarrega o inventário para remover o item listado
                        } else {
                            showToast('Erro', data.message, 'error');
                        }
                    })
                    .finally(() => {
                        // Reabilita o botão
                        confirmBtn.disabled = false;
                        confirmBtn.innerHTML = 'Listar Item';
                    });
            } else {
                showToast('Erro', 'Por favor, insira um preço válido (apenas números inteiros maiores que zero).', 'error');
            }
        });
    }

    loadInventory();
});