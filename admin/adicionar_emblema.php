<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) { header("location: index.php"); exit; }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8"> <title>Adicionar Emblema - Admin</title>
    <link rel="stylesheet" href="admin_style.css"> <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .icon-picker { padding: 10px; background: var(--background-dark); border-radius: 5px; margin-top: 10px; }
        .icon-picker-list { display: flex; flex-wrap: wrap; gap: 15px; list-style: none; padding: 0; }
        .icon-picker-list li { cursor: pointer; font-size: 1.5rem; transition: transform 0.2s; }
        .icon-picker-list li:hover { transform: scale(1.2); color: var(--primary-color-light); }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>
        <div class="main-container">
            <?php include 'header.php'; ?>
            <main class="content">
                <div class="form-wrapper">
                    <h2>Adicionar Novo Emblema</h2>
                    <form action="processa_add_emblema.php" method="post" class="login-form" enctype="multipart/form-data">
                        <div class="input-group"><label>Nome do Emblema</label><input type="text" name="nome" required></div>
                        <div class="input-group"><label>Descrição</label><textarea name="descricao" required rows="3"></textarea></div>
                        <div class="input-group"><label>Preço (em Hero Coins)</label><input type="number" name="preco" required></div>
                        
                        <hr style="border-color: #444; margin: 2rem 0;">
                        
                        <div class="input-group">
                            <label>Imagem do Emblema (Opcional)</label>
                            <input type="file" name="imagem" accept="image/png, image/jpeg, image/gif, image/svg+xml">
                            <small>Se enviar uma imagem, o ícone abaixo será ignorado.</small>
                        </div>
                        <div class="input-group">
                            <label>OU Classe do Ícone (Font Awesome)</label>
                            <input type="text" id="icon-class-input" name="icone_classe" placeholder="Ex: fas fa-crown gold-badge">
                            <small>Clique num ícone abaixo ou <a href="https://fontawesome.com/v6/search?m=free&s=solid" target="_blank">procure mais aqui</a> e copie a classe.</small>
                            <div class="icon-picker">
                                <ul class="icon-picker-list">
                                    <li data-class="fas fa-award"></li>
                                    <li data-class="fas fa-crown gold-badge"></li>
                                    <li data-class="fas fa-rocket rocket-badge"></li>
                                    <li data-class="fas fa-shield-alt"></li>
                                    <li data-class="fas fa-star"></li>
                                    <li data-class="fas fa-gem"></li>
                                    <li data-class="fas fa-skull-crossbones dark-badge"></li>
                                    <li data-class="fas fa-bolt"></li>
                                </ul>
                            </div>
                        </div>

                        <div class="input-group actions">
                            <a href="gerenciar_emblemas.php" class="button cancel">Cancelar</a>
                            <button type="submit" class="button">Adicionar Emblema</button>
                        </div>
                    </form>
                </div>
            </main>
        </div>
    </div>
    <script>
        document.getElementById('sidebar-toggle').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('collapsed');
        });

        // Script para o seletor de ícones
        document.querySelectorAll('.icon-picker-list li').forEach(item => {
            // Adiciona o ícone visualmente
            const iconClass = item.getAttribute('data-class');
            const iconElement = document.createElement('i');
            iconElement.className = iconClass;
            item.appendChild(iconElement);

            // Adiciona o evento de clique
            item.addEventListener('click', () => {
                document.getElementById('icon-class-input').value = iconClass;
            });
        });
    </script>
</body>
</html>