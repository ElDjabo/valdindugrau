// Função para atualizar o contador de notificações na campainha
window.updateNotificationCount = () => {
    const notificationBadge = document.querySelector('.notification-badge');
    if (!notificationBadge) return;
    fetch('buscar_alertas_menu.php') // Usar o novo script que busca tudo
        .then(res => res.json())
        .then(data => {
            if (data.count > 0) {
                notificationBadge.textContent = data.count;
                notificationBadge.style.display = 'flex';
            } else {
                notificationBadge.style.display = 'none';
            }

            // Atualiza o dropdown do menu
            const notificationList = document.getElementById('notification-list-menu');
            if (notificationList) {
                notificationList.innerHTML = '';
                if (data.alerts.length > 0) {
                    data.alerts.forEach(alert => {
                        let icon = 'fa-bell';
                        let link = 'notificacoes_historico.php';
                        if (alert.type === 'review') {
                            icon = 'fa-star';
                            link = 'perfil.php#reviews';
                        }
                        const li = document.createElement('li');
                        li.innerHTML = `<a href="${link}"><i class="fas ${icon}"></i> ${alert.titulo}</a>`;
                        notificationList.appendChild(li);
                    });
                } else {
                    notificationList.innerHTML = '<li class="no-notifications">Nenhuma notificação nova.</li>';
                }
            }
        });
};

// Função para atualizar o saldo de Hero Coins no cabeçalho
const updateHeaderHeroCoins = () => {
    const heroCoinsBalanceSpan = document.getElementById('header-hero-coins-balance');
    if (heroCoinsBalanceSpan) {
        fetch('get_hero_coins.php')
            .then(res => res.json())
            .then(data => {
                if (data && typeof data.hero_coins !== 'undefined') {
                    const currentBalanceAmount = heroCoinsBalanceSpan.textContent.trim().replace(/[^0-9]/g, '');
                    if (currentBalanceAmount != data.hero_coins) {
                        heroCoinsBalanceSpan.innerHTML = `<i class="fas fa-coins"></i> ${data.hero_coins}`;
                    }
                }
            });
    }
};

// ### FUNÇÃO RESTAURADA PARA O MODAL POP-UP ###
const checkForRealTimeNotification = () => {
    fetch('buscar_notificacao.php')
        .then(res => res.json())
        .then(notification => {
            if (notification) {
                const modalOverlay = document.getElementById('notification-modal-overlay');
                const title = document.getElementById('notification-modal-title');
                const message = document.getElementById('notification-modal-message');
                const image = document.getElementById('notification-modal-image');
                const link = document.getElementById('notification-modal-link');

                title.textContent = notification.titulo;
                message.textContent = notification.mensagem;

                if (notification.imagem_url) {
                    image.src = notification.imagem_url;
                    image.style.display = 'block';
                } else {
                    image.style.display = 'none';
                }

                if (notification.link_url) {
                    link.href = notification.link_url;
                    link.style.display = 'inline-flex';
                } else {
                    link.style.display = 'none';
                }

                modalOverlay.classList.add('active');

                // Toca o som de notificação
                const notifySound = new Audio('audio/notify.mp3');
                notifySound.play().catch(e => console.error("Erro ao tocar som:", e));

                // Marca a notificação como vista para não aparecer de novo
                fetch('marcar_notificacao_vista.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ notificacao_id: notification.id })
                }).then(() => {
                    // Atualiza o contador da campainha imediatamente
                    window.updateNotificationCount();
                });
            }
        });
};

document.addEventListener('DOMContentLoaded', () => {
    // --- LÓGICA DO MENU DROPDOWN (UTILIZADOR) ---
    const userDropdown = document.querySelector(".user-menu-dropdown");
    if (userDropdown) {
        userDropdown.querySelector(".dropdown-toggle").addEventListener("click", (e) => {
            e.stopPropagation();
            userDropdown.classList.toggle("show");
        });
    }

    // --- LÓGICA DO DROPDOWN DE NOTIFICAÇÕES ---
    const notificationDropdown = document.querySelector(".notification-dropdown");
    if (notificationDropdown) {
        notificationDropdown.querySelector("#notifications-btn").addEventListener("click", (e) => {
            e.stopPropagation();
            notificationDropdown.classList.toggle("show");
        });
    }

    // Fecha os dropdowns se clicar fora
    window.addEventListener("click", () => {
        if (userDropdown && userDropdown.classList.contains("show")) userDropdown.classList.remove("show");
        if (notificationDropdown && notificationDropdown.classList.contains("show")) notificationDropdown.classList.remove("show");
    });

    // --- LÓGICA DO MODAL DE NOTIFICAÇÃO ---
    const closeModalBtn = document.getElementById('notification-modal-close-btn');
    if (closeModalBtn) {
        closeModalBtn.addEventListener('click', () => {
            document.getElementById('notification-modal-overlay').classList.remove('active');
        });
    }

    // --- INICIA AS VERIFICAÇÕES ---
    updateHeaderHeroCoins();
    window.updateNotificationCount();

    // Define a verificação a cada 5 segundos para o saldo e campainha
    setInterval(updateHeaderHeroCoins, 1000);
    setInterval(window.updateNotificationCount, 1000);

    // Define a verificação para o MODAL POP-UP a cada 15 segundos
    setInterval(checkForRealTimeNotification, 1000);
});