document.addEventListener('DOMContentLoaded', () => {
    const notificationsList = document.getElementById('notifications-list');
    const clearButton = document.getElementById('clear-notifications-btn');
    const paginationContainer = document.getElementById('pagination-container');

    const clearNotificationBadge = () => {
        if (window.updateNotificationCount) {
            window.updateNotificationCount();
        }
    };

    const renderPagination = (pagination) => {
        paginationContainer.innerHTML = '';
        if (pagination.totalPages <= 1) return;

        for (let i = 1; i <= pagination.totalPages; i++) {
            const button = document.createElement('button');
            button.innerText = i;
            button.className = 'pagination-btn';
            if (i === pagination.currentPage) {
                button.classList.add('active');
            }
            button.addEventListener('click', () => {
                if (i !== pagination.currentPage) {
                    loadHistory(i);
                }
            });
            paginationContainer.appendChild(button);
        }
    };

    const loadHistory = (page = 1) => {
        if (!notificationsList || !clearButton) return;
        notificationsList.innerHTML = '<p style="text-align: center; color: var(--text-secondary);">A carregar histórico...</p>';
        clearButton.style.display = 'none';

        fetch(`buscar_historico_notificacoes.php?page=${page}`)
            .then(res => res.json())
            .then(data => {
                notificationsList.innerHTML = '';
                let hasUnread = false;

                if (data.notifications.length === 0) {
                    notificationsList.innerHTML = '<p style="text-align: center; color: var(--text-secondary);">Nenhuma notificação encontrada.</p>';
                    paginationContainer.innerHTML = ''; // Limpa paginação se não houver resultados
                } else {
                    data.notifications.forEach(notif => {
                        if (!notif.is_read) {
                            hasUnread = true;
                        }
                        const item = document.createElement('div');
                        item.className = `notification-item ${!notif.is_read ? 'unread' : ''}`;
                        item.dataset.id = notif.id; // Adiciona ID para referência
                        item.innerHTML = `
                            <button class="delete-notification-btn" title="Excluir notificação"><i class="fas fa-times"></i></button>
                            <div class="notification-content">
                                <div class="notification-header">
                                    <h3 class="notification-title">${notif.titulo}</h3>
                                    <span class="notification-date">${new Date(notif.data_criacao).toLocaleDateString('pt-BR', { day: '2-digit', month: 'long', year: 'numeric' })}</span>
                                </div>
                                <div class="notification-body">
                                    ${notif.imagem_url ? `<img src="${notif.imagem_url}" alt="${notif.titulo}">` : ''}
                                    <p>${notif.mensagem}</p>
                                    ${notif.link_url ? `<a href="${notif.link_url}" target="_blank" class="button notification-link">Ver mais</a>` : ''}
                                </div>
                            </div>
                        `;
                        notificationsList.appendChild(item);
                    });
                }

                if (hasUnread) {
                    clearButton.style.display = 'inline-flex';
                }

                renderPagination(data.pagination);
            })
            .catch(error => {
                console.error('Erro ao carregar histórico:', error);
                notificationsList.innerHTML = '<p style="color: var(--red); text-align: center;">Ocorreu um erro ao carregar o histórico.</p>';
            });
    };

    // Delegação de eventos para os botões de excluir
    notificationsList.addEventListener('click', function (e) {
        const deleteButton = e.target.closest('.delete-notification-btn');
        if (deleteButton) {
            const notificationItem = deleteButton.closest('.notification-item');
            const notificationId = notificationItem.dataset.id;

            notificationItem.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
            notificationItem.style.opacity = '0';
            notificationItem.style.transform = 'translateX(-20px)';

            fetch('esconder_notificacao.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ notification_id: notificationId })
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        setTimeout(() => {
                            notificationItem.remove();
                            // Se a lista ficar vazia, mostra a mensagem
                            if (notificationsList.children.length === 0) {
                                loadHistory(); // Recarrega a página atual para mostrar a mensagem ou a próxima página
                            }
                            clearNotificationBadge(); // Atualiza o contador no menu
                        }, 300);
                    }
                });
        }
    });

    clearButton.addEventListener('click', () => {
        clearButton.disabled = true;
        clearButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> A limpar...';

        fetch('marcar_todas_vistas.php', { method: 'POST' })
            .then(response => {
                if (response.ok) {
                    document.querySelectorAll('.notification-item.unread').forEach(item => {
                        item.classList.remove('unread');
                    });
                    clearButton.style.display = 'none';
                    clearNotificationBadge();
                } else {
                    alert('Erro ao limpar as notificações.');
                }
            })
            .finally(() => {
                clearButton.disabled = false;
                clearButton.innerHTML = '<i class="fas fa-check-double"></i> Marcar todas como lidas';
            });
    });

    loadHistory(1);
});