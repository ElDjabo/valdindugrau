<?php
// --- LÓGICA PARA VERIFICAR ASSINATURA ---
$tem_assinatura_ativa_menu = false;
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    // Apenas faz a consulta se a conexão existir e o utilizador estiver logado
    if (isset($conexao) && $conexao) {
        $stmt_menu = $conexao->prepare("SELECT id FROM subscriptions WHERE user_id = ? AND status = 'active' AND expiration_date > NOW()");
        $stmt_menu->bind_param("i", $_SESSION['id']);
        $stmt_menu->execute();
        if ($stmt_menu->get_result()->num_rows > 0) {
            $tem_assinatura_ativa_menu = true;
        }
        $stmt_menu->close();
    }
}
?>
<header>
    <div class="header-content-wrapper">
        <a href="painel.php" class="logo-link">
            <img src="https://i.imgur.com/6HTHCxL.png" alt="Logo Hero" />
        </a>
        <div class="header-right-wrapper">
            
            <a href="#" id="add-transaction-header-btn" class="button header-button icon-only" title="Adicionar Transação">
                <i class="fas fa-plus"></i>
            </a>

            <div class="notification-dropdown">
                <button class="dropdown-toggle header-button icon-only" id="notifications-btn" title="Notificações">
                    <i class="fas fa-bell"></i>
                    <span class="notification-badge" style="display: none;">0</span>
                </button>
                <div class="dropdown-content">
                    <ul id="notification-list-menu">
                        <li class="no-notifications">Nenhuma notificação nova.</li>
                    </ul>
                    <a href="notificacoes_historico.php" id="view-all-notifications-link">Ver todas as notificações</a>
                </div>
            </div>
            
            <div class="user-menu-dropdown">
                <button class="dropdown-toggle">
                    <i class="fas fa-user"></i>
                    <span>Olá, <strong><?php echo htmlspecialchars($_SESSION["nome"]); ?></strong></span>
                    <span id="header-hero-coins-balance">
                        <i class="fas fa-coins"></i> 0
                    </span>
                    <i class="fas fa-chevron-down" style="font-size: 0.7rem;"></i>
                </button>
                <div class="dropdown-content">
                    <a href="painel.php"><i class="fas fa-chart-line"></i> Painel</a>
                    <a href="perfil.php"><i class="fas fa-user-circle"></i> Meu Perfil</a>
                    
                    <?php if ($tem_assinatura_ativa_menu): ?>
                        <a href="analise.php"><i class="fas fa-chart-pie"></i> Análise Avançada</a>
                    <?php endif; ?>
                    <hr>
                    <a href="metodos.php"><i class="fas fa-book"></i> Métodos Exclusivos</a>
                    <a href="planos.php"><i class="fas fa-star"></i> Planos VIP</a>
                    <hr>
                    <a href="dutching.php"><i class="fas fa-calculator"></i> Calculadora Dutching</a>
                    <a href="surebet.php"><i class="fas fa-balance-scale-right"></i> Calculadora Surebet</a>
                    <hr>
                    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Sair</a>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="modal-overlay" id="confirmation-modal-overlay">
    <div class="modal" id="confirmation-modal">
        <h2 id="confirmation-modal-title">Confirmar Ação</h2>
        <p id="confirmation-modal-message">Tem a certeza de que quer continuar?</p>
        <div class="input-group actions">
            <button class="button cancel" id="confirmation-cancel-btn">Cancelar</button>
            <button class="button" id="confirmation-confirm-btn">Confirmar</button>
        </div>
    </div>
</div>

<div class="modal-overlay" id="notification-modal-overlay">
    <div class="modal" id="notification-modal">
        <h2 id="notification-modal-title"></h2>
        <img id="notification-modal-image" src="" alt="Notificação" style="display: none;">
        <p id="notification-modal-message"></p>
        <div class="input-group actions">
            <a href="#" id="notification-modal-link" class="button" target="_blank" style="display: none;">Ver Mais</a>
            <button class="button cancel" id="notification-modal-close-btn">Fechar</button>
        </div>
    </div>
</div>