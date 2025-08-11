<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) { header("location: index.php"); exit; }
require_once "../config.php";

$emblema_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$emblema_id) { die("ID de emblema inválido."); }

$stmt = $conexao->prepare("SELECT nome, descricao, preco, icone_classe, imagem_url FROM profile_badges WHERE id = ?");
$stmt->bind_param("i", $emblema_id);
$stmt->execute();
$emblema = $stmt->get_result()->fetch_assoc();

if (!$emblema) { die("Emblema não encontrado."); }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8"> <title>Editar Emblema - Admin</title>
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
                    <h2>Editar Emblema</h2>
                    <form action="processa_edit_emblema.php" method="post" class="login-form" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?php echo $emblema_id; ?>">
                        <input type="hidden" name="imagem_antiga" value="<?php echo htmlspecialchars($emblema['imagem_url'] ?? ''); ?>">
                        
                        <div class="input-group"><label>Nome do Emblema</label><input type="text" name="nome" value="<?php echo htmlspecialchars($emblema['nome']); ?>" required></div>
                        <div class="input-group"><label>Descrição</label><textarea name="descricao" required rows="3"><?php echo htmlspecialchars($emblema['descricao']); ?></textarea></div>
                        <div class="input-group"><label>Preço (em Hero Coins)</label><input type="number" name="preco" value="<?php echo htmlspecialchars($emblema['preco']); ?>" required></div>

                        <hr style="border-color: #444; margin: 2rem 0;">

                        <div class="input-group">
                            <label>Imagem Atual</label>
                            <?php if (!empty($emblema['imagem_url'])): ?>
                                <img src="../<?php echo htmlspecialchars($emblema['imagem_url']); ?>" alt="Imagem Atual" style="max-width: 80px; border-radius: 8px; margin-bottom: 10px;">
                            <?php else: ?><p style="color: var(--text-secondary); font-size: 0.9rem;">Nenhuma imagem.</p><?php endif; ?>
                            <label for="imagem" style="font-size: 0.9rem; margin-top: 10px;">Substituir Imagem (Opcional)</label>
                            <input type="file" name="imagem" id="imagem" accept="image/png, image/jpeg, image/gif, image/svg+xml">
                        </div>
                        <div class="input-group">
                            <label>OU Classe do Ícone (Font Awesome)</label>
                            <input type="text" id="icon-class-input" name="icone_classe" value="<?php echo htmlspecialchars($emblema['icone_classe'] ?? ''); ?>" placeholder="Ex: fas fa-crown gold-badge">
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
                            <button type="submit" class="button">Atualizar Emblema</button>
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
            const iconClass = item.getAttribute('data-class');
            const iconElement = document.createElement('i');
            iconElement.className = iconClass;
            item.appendChild(iconElement);
            item.addEventListener('click', () => {
                document.getElementById('icon-class-input').value = iconClass;
            });
        });
    </script>
</body>
</html>