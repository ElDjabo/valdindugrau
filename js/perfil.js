document.addEventListener('DOMContentLoaded', () => {
    // Referências a todos os elementos do DOM
    const subscriptionContainer = document.getElementById('subscription-info-container');
    const overviewContainer = document.getElementById('profile-overview-container');
    const badgesGrid = document.getElementById('my-badges-grid');
    const achievementsGrid = document.getElementById('my-achievements-grid');
    const tabs = document.querySelectorAll('.tab-link');
    const tabPanes = document.querySelectorAll('.tab-pane');
    const params = new URLSearchParams(window.location.search);
    let userId = params.get('id');

    // --- FUNÇÕES AUXILIARES ---
    const formatCurrency = (value) => Number(value).toLocaleString("pt-BR", { style: "currency", currency: "BRL" });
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

    // --- LÓGICA DAS ABAS ---
    tabs.forEach(tab => {
        tab.addEventListener('click', (e) => {
            e.preventDefault();
            const target = tab.dataset.tab;
            tabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            tabPanes.forEach(pane => pane.id === target ? pane.classList.add('active') : pane.classList.remove('active'));
        });
    });

    // --- FUNÇÕES DE RENDERIZAÇÃO ---
    const renderTelegramLinkButton = (user) => {
        const profileCard = overviewContainer.querySelector('.profile-card');
        if (profileCard && user.id == user.own_id && !user.telegram_id && user.telegram_link_code) {
            const botUsername = "herocoinsbot";
            const magicLink = `https://t.me/${botUsername}?start=${user.telegram_link_code}`;
            const buttonHTML = `<div style="margin-top: 1.5rem; width: 100%;"><a href="${magicLink}" target="_blank" class="button" style="background-color: #0088cc;"><i class="fab fa-telegram-plane" style="margin-right: 0.5rem;"></i> Vincular com Telegram</a></div>`;
            profileCard.insertAdjacentHTML('beforeend', buttonHTML);
        }
    };

    const renderSubscriptionInfo = (subscription) => {
        if (!subscriptionContainer) return;
        if (!subscription) {
            subscriptionContainer.innerHTML = `<div class="subscription-card inactive"><h3><i class="fas fa-star"></i> Minha Assinatura</h3><p>Você ainda não tem uma assinatura ativa.</p><a href="planos.php" class="button">Ver Planos</a></div>`;
        } else {
            let statusText, statusClass, actionButton = '';
            const expirationDate = new Date(subscription.expiration_date);
            const formattedDate = expirationDate.toLocaleDateString('pt-BR', { day: '2-digit', month: 'long', year: 'numeric' });
            switch (subscription.status) {
                case 'active': statusText = 'Ativa'; statusClass = 'active'; break;
                case 'expired': case 'canceled': statusText = 'Expirada'; statusClass = 'expired'; actionButton = `<a href="planos.php" class="button">Renovar Assinatura</a>`; break;
                default: statusText = 'Pendente'; statusClass = 'pending'; break;
            }
            subscriptionContainer.innerHTML = `<div class="subscription-card ${statusClass}"><h3><i class="fas fa-star"></i> Minha Assinatura</h3><div class="sub-details"><div class="sub-detail-item"><span>Plano:</span><strong>${subscription.plan_name}</strong></div><div class="sub-detail-item"><span>Status:</span><strong class="status-badge ${statusClass}">${statusText}</strong></div><div class="sub-detail-item"><span>Válida até:</span><strong>${formattedDate}</strong></div></div>${actionButton}</div>`;
        }
        subscriptionContainer.style.display = 'block';
    };

    const renderProfileOverview = (user, stats) => {
        const badgeVisual = user.badge_image ? `<img src="${user.badge_image}" class="profile-badge-image" title="${user.badge_name}">` : (user.badge_icon ? `<i class="badge-icon ${user.badge_icon}" title="${user.badge_name}"></i>` : '');
        const avatarContent = user.foto_perfil ? `<img src="${user.foto_perfil}" alt="Foto de Perfil">` : `<i class="fas fa-user"></i>`;
        let memberSince = user.data_registo ? new Date(user.data_registo).toLocaleDateString('pt-BR', { year: 'numeric', month: 'long', day: 'numeric' }) : 'Data indisponível';
        const aboutMe = user.sobre_mim ? `<p>"${user.sobre_mim.replace(/\n/g, '<br>')}"</p>` : '<p><i>Nenhuma biografia adicionada.</i></p>';

        overviewContainer.innerHTML = `
            <div class="profile-card">
                <div class="profile-avatar">${avatarContent}</div>
                <h2 class="profile-name">${user.nome} ${badgeVisual}</h2>
                <div class="profile-meta">
                    <span><i class="fas fa-calendar-alt"></i> Membro desde: <span>${memberSince}</span></span>
                    <span><i class="fas fa-trophy"></i> Ranking Geral: <span>#${stats.geral_rank}</span></span>
                </div>
            </div>
            <div class="stats-card">
                 <div class="stat-item main-stat"><h4><i class="fas fa-wallet"></i> Saldo Total</h4><p>${formatCurrency(stats.total_balance)}</p></div>
                 <div class="stat-item"><h4><i class="fas fa-exchange-alt"></i> Total de Transações</h4><p>${stats.transaction_count}</p></div>
                 <div class="about-me-card"><h3><i class="fas fa-quote-left"></i> Sobre Mim</h3>${aboutMe}</div>
            </div>`;
    };

    const renderBadgesGrid = (badges, equippedBadgeId, isOwner) => {
        if (!badgesGrid) return;
        badgesGrid.innerHTML = '';
        if (!badges || badges.length === 0) {
            badgesGrid.innerHTML = '<p style="text-align: center; color: var(--text-secondary);">Este utilizador não possui emblemas.</p>';
            return;
        }
        badges.forEach(badge => {
            const isEquipped = badge.id == equippedBadgeId;
            const card = document.createElement('div');
            card.className = `badge-card ${isEquipped ? 'equipped' : ''}`;
            card.dataset.id = badge.id;
            const badgeVisual = badge.imagem_url ? `<div class="badge-icon"><img src="${badge.imagem_url}" alt="${badge.nome}"></div>` : `<div class="badge-icon"><i class="${badge.icone_classe}"></i></div>`;
            const buttonHTML = isOwner ? `<button class="button equip-btn">${isEquipped ? 'Desequipar' : 'Equipar'}</button>` : '';
            card.innerHTML = `${badgeVisual}<h3 class="badge-name">${badge.nome}</h3><p class="badge-description">${badge.descricao}</p>${buttonHTML}`;
            badgesGrid.appendChild(card);
        });
    };

    const renderAchievementsGrid = (achievements) => {
        if (!achievementsGrid) return;
        achievementsGrid.innerHTML = '';
        if (!achievements || achievements.length === 0) {
            achievementsGrid.innerHTML = '<p style="text-align: center; color: var(--text-secondary);">Este utilizador não tem conquistas.</p>';
            return;
        }
        achievements.forEach(badge => {
            const card = document.createElement('div');
            card.className = 'achievement-card';
            card.innerHTML = `<div class="achievement-icon"><i class="fas ${badge.icon}"></i></div><h3 class="achievement-name">${badge.name}</h3><p class="achievement-description">${badge.description}</p>`;
            achievementsGrid.appendChild(card);
        });
    };

    const populateSettingsForm = (user) => {
        const form = document.querySelector('.settings-form');
        if (!form) return;
        document.getElementById('avatar-preview').src = user.foto_perfil || 'https://i.imgur.com/6HTHCxL.png';
        form.querySelector('#foto_antiga').value = user.foto_perfil || '';
        form.querySelector('#nome').value = user.nome;
        form.querySelector('#username').value = user.username;
        form.querySelector('#sobre_mim').value = user.sobre_mim || '';
    };

    // --- LÓGICA PARA AS NOTIFICAÇÕES PUSH ---
    const enablePushBtn = document.getElementById('enable-push-btn');
    const pushStatus = document.getElementById('push-status');
    const applicationServerPublicKey = 'BPDYUlT6yqn1kRR9GB7hd5FGSi40xVVPoNALf3NCI836HSIyHaIx2O9z9oXMWITf9EL2nDXoC5hSF6YtZBaxDCs';

    function urlB64ToUint8Array(base64String) {
        const padding = '='.repeat((4 - base64String.length % 4) % 4);
        const base64 = (base64String + padding).replace(/\-/g, '+').replace(/_/g, '/');
        const rawData = window.atob(base64);
        const outputArray = new Uint8Array(rawData.length);
        for (let i = 0; i < rawData.length; ++i) { outputArray[i] = rawData.charCodeAt(i); }
        return outputArray;
    }

    const updateUI = (isSubscribed) => {
        if (!pushStatus || !enablePushBtn) return;
        if (isSubscribed) {
            pushStatus.textContent = '✅ As notificações estão ativadas para este dispositivo.';
            enablePushBtn.textContent = 'Desativar Notificações (em breve)';
            enablePushBtn.disabled = true;
        } else {
            pushStatus.textContent = '❌ As notificações não estão ativas.';
            enablePushBtn.textContent = 'Ativar Notificações';
            enablePushBtn.disabled = false;
        }
    };

    const subscribeUser = () => {
        const applicationServerKey = urlB64ToUint8Array(applicationServerPublicKey);
        navigator.serviceWorker.ready.then(registration => {
            registration.pushManager.subscribe({ userVisibleOnly: true, applicationServerKey: applicationServerKey })
                .then(pushSubscription => {
                    fetch('salvar_inscricao_push.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(pushSubscription) })
                        .then(response => {
                            if (response.ok) {
                                showToast('Sucesso!', 'Notificações ativadas com sucesso!', 'success');
                                updateUI(true);
                            } else { throw new Error('Falha ao salvar a inscrição.'); }
                        });
                })
                .catch(err => {
                    if (Notification.permission === 'denied') {
                        showToast('Bloqueado', 'Você bloqueou as notificações. Altere nas configurações do seu navegador.', 'error');
                    } else {
                        showToast('Erro', 'Não foi possível ativar as notificações.', 'error');
                    }
                    updateUI(false);
                });
        });
    };

    if (enablePushBtn) {
        enablePushBtn.addEventListener('click', () => {
            if ('Notification' in window && 'serviceWorker' in navigator) {
                Notification.requestPermission(status => {
                    if (status === 'granted') {
                        subscribeUser();
                    }
                });
            }
        });
        navigator.serviceWorker.ready.then(reg => {
            reg.pushManager.getSubscription().then(subscription => updateUI(subscription !== null));
        });
    }

    // --- FUNÇÃO PRINCIPAL PARA CARREGAR OS DADOS ---
    const loadProfileData = (profileIdToLoad = null) => {
        const targetUserId = profileIdToLoad || userId;
        let url = `buscar_perfil.php`;
        if (targetUserId) { url += `?id=${targetUserId}`; }

        fetch(url).then(res => res.json()).then(data => {
            if (data.success) {
                if (!userId) { userId = data.user.id; }
                const isOwner = !targetUserId || targetUserId == data.user.own_id;

                renderProfileOverview(data.user, data.stats);
                renderTelegramLinkButton(data.user);
                renderBadgesGrid(data.my_badges, data.user.equipped_badge_id, isOwner);

                fetch('buscar_minhas_conquistas.php?id=' + (targetUserId || '')).then(res => res.json()).then(achievements => renderAchievementsGrid(achievements));

                if (isOwner) {
                    renderSubscriptionInfo(data.subscription);
                    populateSettingsForm(data.user);
                } else {
                    document.querySelector('[data-tab="settings"]').style.display = 'none';
                }
            } else {
                document.querySelector('.profile-page').innerHTML = '<p style="color: var(--red);">Utilizador não encontrado.</p>';
            }
        });
    };

    // --- EVENT LISTENERS ---
    if (badgesGrid) {
        badgesGrid.addEventListener('click', e => {
            if (e.target.classList.contains('equip-btn')) {
                const card = e.target.closest('.badge-card');
                const badgeId = card.dataset.id;
                const isEquipping = !card.classList.contains('equipped');
                fetch('equipar_badge.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ badge_id: isEquipping ? badgeId : null }) })
                    .then(res => res.json()).then(data => {
                        if (data.success) {
                            showToast('Sucesso!', `Emblema ${isEquipping ? 'equipado' : 'desequipado'}!`);
                            loadProfileData(userId);
                        } else { showToast('Erro', data.message, 'error'); }
                    });
            }
        });
    }

    loadProfileData();
});