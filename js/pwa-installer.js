// js/pwa-installer.js

// Variável para guardar o evento de instalação
let deferredPrompt;
const installButton = document.getElementById('install-pwa-btn');

// 1. Captura o evento de instalação do navegador
window.addEventListener('beforeinstallprompt', (e) => {
    // Previne que o mini-infobar padrão do Chrome apareça
    e.preventDefault();
    // Guarda o evento para que possa ser acionado mais tarde
    deferredPrompt = e;
    // Mostra o nosso botão de instalação personalizado
    if (installButton) {
        installButton.style.display = 'block';
    }
    console.log('`beforeinstallprompt` foi acionado');
});

// 2. Adiciona o evento de clique ao nosso botão
if (installButton) {
    installButton.addEventListener('click', async () => {
        // Esconde o nosso botão, pois ele só pode ser usado uma vez
        installButton.style.display = 'none';
        // Mostra o pop-up de instalação oficial
        deferredPrompt.prompt();
        // Espera pela escolha do utilizador
        const { outcome } = await deferredPrompt.userChoice;
        console.log(`Escolha do utilizador: ${outcome}`);
        // Limpa a variável, pois o evento já foi usado
        deferredPrompt = null;
    });
}

// 3. Regista o Service Worker (cérebro offline), como já tínhamos
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js')
            .then(registration => {
                console.log('Service Worker registado com sucesso:', registration.scope);
            })
            .catch(error => {
                console.error('Falha CRÍTICA ao registar o Service Worker:', error);
            });
    });
}