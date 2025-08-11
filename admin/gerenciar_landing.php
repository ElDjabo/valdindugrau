<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) { header("location: index.php"); exit; }
require_once "../config.php";

// Busca o conteúdo atual da base de dados
$result = $conexao->query("SELECT section_key, content_value FROM landing_page_content");
$content = [];
while($row = $result->fetch_assoc()) {
    $content[$row['section_key']] = $row['content_value'];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerir Landing Page - Admin</title>
    <link rel="stylesheet" href="admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>
        <div class="main-container">
            <?php include 'header.php'; ?>
            <main class="content">
                <h2><i class="fas fa-edit"></i> Gerir Conteúdo da Landing Page</h2>

                <?php if(isset($_GET['success'])): ?>
                    <p class="success-message" style="background: var(--green); color: var(--white); padding: 1rem; border-radius: .5rem; text-align: center; margin-bottom: 1.5rem;">Conteúdo atualizado com sucesso!</p>
                <?php endif; ?>

                <div class="form-wrapper">
                    <form action="processa_landing.php" method="post" class="login-form">
                        <h3>Secção Principal (Hero)</h3>
                        <div class="input-group">
                            <label>Título Principal</label>
                            <input type="text" name="hero_title" value="<?php echo htmlspecialchars($content['hero_title'] ?? ''); ?>">
                        </div>
                        <div class="input-group">
                            <label>Subtítulo</label>
                            <textarea name="hero_subtitle" rows="4"><?php echo htmlspecialchars($content['hero_subtitle'] ?? ''); ?></textarea>
                        </div>

                        <hr style="border-color: #444; margin: 2rem 0;">

                        <h3>Funcionalidades</h3>
                        <div class="input-group">
                            <label>Título da Funcionalidade 1</label>
                            <input type="text" name="feature_1_title" value="<?php echo htmlspecialchars($content['feature_1_title'] ?? ''); ?>">
                        </div>
                        <div class="input-group">
                            <label>Texto da Funcionalidade 1</label>
                            <textarea name="feature_1_text" rows="3"><?php echo htmlspecialchars($content['feature_1_text'] ?? ''); ?></textarea>
                        </div>
                        <br>
                        <div class="input-group">
                            <label>Título da Funcionalidade 2</label>
                            <input type="text" name="feature_2_title" value="<?php echo htmlspecialchars($content['feature_2_title'] ?? ''); ?>">
                        </div>
                        <div class="input-group">
                            <label>Texto da Funcionalidade 2</label>
                            <textarea name="feature_2_text" rows="3"><?php echo htmlspecialchars($content['feature_2_text'] ?? ''); ?></textarea>
                        </div>
                        <br>
                        <div class="input-group">
                            <label>Título da Funcionalidade 3</label>
                            <input type="text" name="feature_3_title" value="<?php echo htmlspecialchars($content['feature_3_title'] ?? ''); ?>">
                        </div>
                        <div class="input-group">
                            <label>Texto da Funcionalidade 3</label>
                            <textarea name="feature_3_text" rows="3"><?php echo htmlspecialchars($content['feature_3_text'] ?? ''); ?></textarea>
                        </div>

                        <div class="input-group actions">
                            <button type="submit" class="button">Salvar Alterações</button>
                        </div>
                    </form>
                </div>
            </main>
        </div>
    </div>
    <script> document.getElementById('sidebar-toggle').addEventListener('click', function() { document.querySelector('.sidebar').classList.toggle('collapsed'); }); </script>
</body>
</html>