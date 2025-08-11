document.addEventListener('DOMContentLoaded', () => {
    const shopGrid = document.getElementById('shop-grid');
    const badgeGrid = document.getElementById('badge-shop-grid');
    const heroCoinsBalanceSpan = document.getElementById('header-hero-coins-balance');
    let currentHeroCoins = 0;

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

    const updateBalanceDisplay = (newBalance) => {
        currentHeroCoins = newBalance;
        if (heroCoinsBalanceSpan) {
            heroCoinsBalanceSpan.innerHTML = `<i class="fas fa-coins"></i> ${newBalance}`;
        }
    };

    const fetchBalance = () => {
        fetch('get_hero_coins.php')
            .then(res => res.json())
            .then(data => {
                if (data && typeof data.hero_coins !== 'undefined') {
                    updateBalanceDisplay(data.hero_coins);
                }
            });
    };

    const loadProducts = () => {
        fetch('buscar_produtos.php')
            .then(res => res.json())
            .then(data => {
                // Carrega Itens Normais da Loja
                if (shopGrid) {
                    shopGrid.innerHTML = '';
                    if (data.items.length === 0) {
                        shopGrid.innerHTML = '<p style="text-align: center; color: var(--text-secondary);">Nenhum item disponível no momento.</p>';
                    } else {
                        data.items.forEach(prod => {
                            const card = document.createElement('div');
                            card.className = 'product-card';

                            const isSoldOut = prod.estoque !== null && prod.estoque <= 0;
                            if (isSoldOut) {
                                card.classList.add('sold-out');
                            }

                            let stockText = '<span style="color: var(--green);">Estoque: Ilimitado</span>';
                            if (prod.estoque !== null) {
                                stockText = `<span style="color: ${prod.estoque <= 5 ? 'var(--red)' : 'var(--primary-color-light)'};">Restam: ${prod.estoque} unidades</span>`;
                            }

                            card.innerHTML = `
                                <div class="product-image-container"><img src="${prod.imagem_url || 'https://i.imgur.com/6HTHCxL.png'}" class="product-image"></div>
                                <div class="product-info">
                                    <p class="product-stock">${stockText}</p>
                                    <h3 class="product-title">${prod.nome}</h3>
                                    <p class="product-description">${prod.descricao || ''}</p>
                                    <div class="product-footer">
                                        <span class="product-price"><i class="fas fa-coins"></i> ${prod.preco}</span>
                                        <button class="button buy-item-btn" data-id="${prod.id}" ${isSoldOut ? 'disabled' : ''}>Comprar</button>
                                    </div>
                                </div>`;
                            shopGrid.appendChild(card);
                        });
                    }
                }

                // Carrega Emblemas de Perfil
                if (badgeGrid) {
                    badgeGrid.innerHTML = '';
                    const existingTitle = badgeGrid.parentElement.querySelector('.section-title');
                    if (!existingTitle) {
                        const titleElement = document.createElement('h2');
                        titleElement.className = 'section-title';
                        titleElement.innerHTML = '<i class="fas fa-award"></i> Emblemas de Perfil';
                        badgeGrid.insertAdjacentElement('beforebegin', titleElement);
                    }

                    if (data.badges.length === 0) {
                        badgeGrid.innerHTML = '<p style="text-align: center; color: var(--text-secondary);">Nenhum emblema disponível no momento.</p>';
                    } else {
                        data.badges.forEach(badge => {
                            const card = document.createElement('div');
                            card.className = 'badge-card-loja';

                            const badgeVisual = badge.imagem_url
                                ? `<img src="${badge.imagem_url}" class="badge-image-preview" alt="${badge.nome}">`
                                : `<i class="badge-icon ${badge.icone_classe}"></i>`;

                            card.innerHTML = `
                                ${badgeVisual}
                                <div class="badge-info">
                                    <h3 class="badge-name">${badge.nome}</h3>
                                    <p class="badge-description">${badge.descricao}</p>
                                    <div class="badge-footer">
                                        <span class="product-price"><i class="fas fa-coins"></i> ${badge.preco}</span>
                                        <button class="button buy-badge-btn" data-id="${badge.id}">Comprar</button>
                                    </div>
                                </div>
                            `;
                            badgeGrid.appendChild(card);
                        });
                    }
                }
            });
    };

    // Delegação de eventos para os botões de compra
    document.body.addEventListener('click', e => {
        const buyItemButton = e.target.closest('.buy-item-btn');
        const buyBadgeButton = e.target.closest('.buy-badge-btn');

        if (buyItemButton) {
            const productId = buyItemButton.dataset.id;
            const card = buyItemButton.closest('.product-card');
            const price = parseInt(card.querySelector('.product-price').textContent.replace(/[^0-9]/g, ''));

            if (currentHeroCoins < price) {
                showToast('Erro', 'Você não tem Hero Coins suficientes!', 'error');
                return;
            }

            const itemName = card.querySelector('.product-title').textContent.trim();
            if (confirm(`Comprar o item "${itemName}" por ${price} Hero Coins?`)) {
                fetch('comprar_item.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ produto_id: productId })
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            showToast('Sucesso!', 'Item comprado! Verifique "Minhas Compras".');
                            updateBalanceDisplay(data.new_balance);
                            loadProducts(); // Recarrega os produtos para atualizar o estoque
                        } else {
                            showToast('Erro', data.message, 'error');
                        }
                    });
            }
        }

        if (buyBadgeButton) {
            const badgeId = buyBadgeButton.dataset.id;
            const card = buyBadgeButton.closest('.badge-card-loja');
            const price = parseInt(card.querySelector('.product-price').textContent.replace(/[^0-9]/g, ''));

            if (currentHeroCoins < price) {
                showToast('Erro', 'Você não tem Hero Coins suficientes!', 'error');
                return;
            }

            const badgeName = card.querySelector('.badge-name').textContent.trim();
            if (confirm(`Comprar o emblema "${badgeName}" por ${price} Hero Coins?`)) {
                fetch('comprar_badge.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ badge_id: badgeId })
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            showToast('Sucesso!', 'Emblema comprado! Vá para o seu perfil para equipá-lo.');
                            updateBalanceDisplay(data.new_balance);
                        } else {
                            showToast('Erro', data.message, 'error');
                        }
                    });
            }
        }
    });

    fetchBalance();
    loadProducts();
});