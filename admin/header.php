<header class="main-header">
    <button class="sidebar-toggle" id="sidebar-toggle"><i class="fas fa-bars"></i></button>
    <div class="user-info">
        <span>Admin: <strong><?php echo htmlspecialchars($_SESSION["admin_username"]); ?></strong></span>
        <a href="logout.php" class="button-logout">Sair</a>
    </div>
</header>