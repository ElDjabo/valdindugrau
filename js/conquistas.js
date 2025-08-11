document.addEventListener('DOMContentLoaded', () => {
    const badgesGrid = document.getElementById('badges-grid');
    if (badgesGrid) {
        fetch('buscar_minhas_conquistas.php')
            .then(response => response.json())
            .then(badges => {
                badgesGrid.innerHTML = ''; // Limpa o conteúdo
                if (badges.length === 0) {
                    // Mensagem para quando o utilizador ainda não ganhou nada
                    badgesGrid.innerHTML = '<p class="page-subtitle">Você ainda não ganhou nenhuma conquista. Continue a usar a plataforma!</p>';
                    return;
                }
                badges.forEach(badge => {
                    const badgeCard = document.createElement('div');
                    // Agora todos os cartões recebem o mesmo estilo de "conquistado"
                    badgeCard.className = 'badge-card';

                    badgeCard.innerHTML = `
                        <i class="fas ${badge.icon} badge-icon"></i>
                        <h3 class="badge-name">${badge.name}</h3>
                        <p class="badge-description">${badge.description}</p>
                    `;
                    badgesGrid.appendChild(badgeCard);
                });
            })
            .catch(error => {
                console.error('Erro ao carregar conquistas:', error);
                badgesGrid.innerHTML = '<p class="page-subtitle" style="color: var(--red);">Ocorreu um erro ao carregar as suas conquistas.</p>';
            });
    }
});