<?php $current_page = basename($_SERVER['PHP_SELF']); ?>
<nav class="sidebar">
    <div class="logo-container"> <a href="dashboard.php"><img src="https://i.imgur.com/6HTHCxL.png" alt="Logo Hero" /></a> </div>
    <ul class="sidebar-menu">
        <li><a href="dashboard.php" class="<?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>"><i class="fas fa-chart-pie"></i> <span>Dashboard</span></a></li>
        <li><a href="gerenciar_usuarios.php" class="<?php echo in_array($current_page, ['gerenciar_usuarios.php', 'editar_usuario.php']) ? 'active' : ''; ?>"><i class="fas fa-users"></i> <span>Gerir Utilizadores</span></a></li>
        
        <li class="menu-title">Assinaturas</li>
        <li><a href="gerenciar_planos.php" class="<?php echo ($current_page == 'gerenciar_planos.php') ? 'active' : ''; ?>"><i class="fas fa-star"></i> <span>Gerir Planos</span></a></li>
        <li><a href="gerenciar_assinaturas.php" class="<?php echo ($current_page == 'gerenciar_assinaturas.php') ? 'active' : ''; ?>"><i class="fas fa-user-check"></i> <span>Gerir Assinantes</span></a></li>
        
        <li class="menu-title">Conteúdo e Loja</li>
        <li><a href="gerenciar_metodos.php" class="<?php echo in_array($current_page, ['gerenciar_metodos.php', 'editor_metodo.php']) ? 'active' : ''; ?>"><i class="fas fa-book"></i> <span>Gerir Métodos</span></a></li>
        <li><a href="gerenciar_emblemas.php" class="<?php echo in_array($current_page, ['gerenciar_emblemas.php', 'adicionar_emblema.php', 'editar_emblema.php']) ? 'active' : ''; ?>"><i class="fas fa-award"></i> <span>Gerir Emblemas</span></a></li>
        
        <li class="menu-title">Comunicação</li>
        <li><a href="gerenciar_notificacoes.php" class="<?php echo ($current_page == 'gerenciar_notificacoes.php') ? 'active' : ''; ?>"><i class="fas fa-bell"></i> <span>Notificações</span></a></li>
        
        <li class="menu-title">Eventos</li>
        <li><a href="criar_caca_tesouro.php" class="<?php echo ($current_page == 'criar_caca_tesouro.php') ? 'active' : ''; ?>"><i class="fas fa-gem"></i> <span>Caça ao Tesouro</span></a></li>
        
        <li class="menu-title">Gestão</li>
        <li><a href="gerenciar_admins.php" class="<?php echo in_array($current_page, ['gerenciar_admins.php', 'adicionar_admin.php']) ? 'active' : ''; ?>"><i class="fas fa-user-shield"></i> <span>Gerir Admins</span></a></li>
        <li><a href="ver_logs.php" class="<?php echo ($current_page == 'ver_logs.php') ? 'active' : ''; ?>"><i class="fas fa-clipboard-list"></i> <span>Atividades de Admins</span></a></li>
        </ul>
</nav>