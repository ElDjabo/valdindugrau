document.addEventListener('DOMContentLoaded', () => {
    const formatCurrency = (value) => {
        return Number(value).toLocaleString("pt-BR", {
            style: "currency",
            currency: "BRL"
        });
    };

    const rankingPageContainer = document.querySelector(".ranking-page-container");
    if (rankingPageContainer) {
        const filters = document.querySelectorAll(".filter-btn");
        const rankingListContainer = document.getElementById("ranking-list-full");

        const loadFullRanking = (period = "all") => {
            rankingListContainer.innerHTML = '<p style="text-align: center; color: var(--text-secondary);">A carregar ranking...</p>';

            fetch(`buscar_ranking.php?period=${period}`)
                .then(response => response.json())
                .then(data => {
                    rankingListContainer.innerHTML = "";
                    if (data.length === 0) {
                        rankingListContainer.innerHTML = '<p class="no-data-message">Não há dados para este período.</p>';
                        return;
                    }
                    data.forEach((user, index) => {
                        const item = document.createElement("div");
                        item.className = "ranking-item-full";

                        const avatarContent = user.foto_perfil
                            ? `<img src="${user.foto_perfil}" alt="Foto de ${user.nome}">`
                            : `<i class="fas fa-user"></i>`;

                        // Adiciona o ícone do emblema equipado (coroa, caveira, etc.)
                        const badgeHTML = user.badge_icon ? `<i class="badge-icon ${user.badge_icon}"></i>` : '';

                        item.innerHTML = `
                            <div class="rank-position">#${index + 1}</div>
                            <div class="rank-user">
                                <div class="rank-avatar">${avatarContent}</div>
                                <a href="perfil.php?id=${user.id}" class="user-name-link">
                                    <span>${user.nome}</span>
                                    ${badgeHTML}
                                </a>
                            </div>
                            <div class="rank-balance">${formatCurrency(user.total_balance)}</div>
                        `;
                        rankingListContainer.appendChild(item);
                    });
                })
                .catch(error => {
                    console.error("Erro ao carregar ranking completo:", error);
                    rankingListContainer.innerHTML = '<p class="no-data-message" style="color: var(--red);">Ocorreu um erro ao carregar o ranking.</p>';
                });
        };

        filters.forEach(button => {
            button.addEventListener('click', () => {
                filters.forEach(btn => btn.classList.remove("active"));
                button.classList.add("active");
                const period = button.getAttribute("data-period");
                loadFullRanking(period);
            });
        });

        loadFullRanking();
    }
});