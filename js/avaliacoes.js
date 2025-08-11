document.addEventListener('DOMContentLoaded', () => {
    const reviewsContainer = document.getElementById('reviews-container');
    const pendingReviewsSection = document.getElementById('pending-reviews-section');

    const showToast = (title, message, type = 'success') => {
        // ... (cole aqui a sua função showToast de js/script.js)
    };

    const loadPendingReviews = () => {
        if (!reviewsContainer || !pendingReviewsSection) return;
        fetch('buscar_avaliacoes_pendentes.php')
            .then(res => res.json())
            .then(data => {
                if (data.success && data.avaliacoes.length > 0) {
                    pendingReviewsSection.style.display = 'block';
                    reviewsContainer.innerHTML = '';
                    data.avaliacoes.forEach(review => {
                        const card = document.createElement('div');
                        card.className = 'review-card';
                        card.innerHTML = `
                            <div class="review-info">
                                <img src="${review.imagem_url || 'https://i.imgur.com/6HTHCxL.png'}">
                                <span>Você comprou <strong>${review.nome}</strong> de <strong>${review.vendedor_nome}</strong>.</span>
                            </div>
                            <div class="review-actions">
                                <button class="button rate-btn" data-historico-id="${review.historico_id}" data-vendedor-id="${review.vendedor_id}">Avaliar Vendedor</button>
                            </div>
                        `;
                        reviewsContainer.appendChild(card);
                    });
                } else {
                    pendingReviewsSection.style.display = 'none';
                    reviewsContainer.innerHTML = '<p style="text-align: center; color: var(--text-secondary);">Você não tem nenhuma avaliação pendente.</p>';
                }
            });
    };

    if (reviewsContainer) {
        // ... (código para o clique no botão de avaliar) ...
    }

    // Carrega as avaliações se o utilizador estiver na página do painel
    if (document.getElementById('balance')) { 
        loadPendingReviews();
    }
});