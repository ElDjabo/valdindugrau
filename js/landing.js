document.addEventListener('DOMContentLoaded', () => {
    // --- ANIMAÇÃO DE SCROLL ---
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, {
        threshold: 0.1
    });

    const elementsToAnimate = document.querySelectorAll('.fade-in-section');
    elementsToAnimate.forEach(el => observer.observe(el));

    // --- LÓGICA DO FAQ (ACORDEÃO) ---
    const faqItems = document.querySelectorAll('.faq-item');
    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');
        question.addEventListener('click', () => {
            const currentlyActive = document.querySelector('.faq-item.active');
            if (currentlyActive && currentlyActive !== item) {
                currentlyActive.classList.remove('active');
            }
            item.classList.toggle('active');
        });
    });

    // --- LÓGICA DO TOAST DE ATIVIDADE ---
    const activityToastContainer = document.getElementById('activity-toast-container');

    const showActivityToast = (message) => {
        if (!activityToastContainer) return;

        const toast = document.createElement('div');
        toast.className = 'activity-toast';
        toast.innerHTML = `<i class="fas fa-users"></i> <span>${message}</span>`;

        activityToastContainer.appendChild(toast);
        setTimeout(() => {
            toast.classList.add('show');
        }, 100);

        setTimeout(() => {
            toast.classList.remove('show');
            toast.addEventListener('transitionend', () => {
                toast.remove();
            });
        }, 6000);
    };

    const fetchAndShowActivity = () => {
        fetch('buscar_atividade_recente.php')
            .then(res => res.json())
            .then(data => {
                if (data.success && data.message) {
                    showActivityToast(data.message);
                }
            })
            .catch(error => console.error("Erro ao buscar atividade:", error));
    };

    // Mostra o primeiro toast após 5 segundos, e depois a cada 8 segundos
    setTimeout(() => {
        fetchAndShowActivity();
        setInterval(fetchAndShowActivity, 8000);
    }, 5000);
});