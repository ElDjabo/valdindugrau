<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) { header("location: index.php"); exit; }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8"> <title>Adicionar Produto - Admin</title>
    <link rel="stylesheet" href="admin_style.css"> <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>
        <div class="main-container">
            <?php include 'header.php'; ?>
            <main class="content">
                <div class="form-wrapper">
                    <h2>Adicionar Novo Produto</h2>
                    <form action="processa_add_produto.php" method="post" class="login-form" enctype="multipart/form-data">
                        <div class="input-group"><label>Nome do Produto</label><input type="text" name="nome" required></div>
                        <div class="input-group"><label>Descrição</label><textarea name="descricao" required rows="3"></textarea></div>
                        <div class="input-group"><label>Preço (em Hero Coins)</label><input type="number" name="preco" required></div>
                        <div class="input-group">
    <label>Estoque (Opcional)</label>
    <input type="number" name="estoque" placeholder="Deixe em branco para estoque infinito">
</div>
                        <div class="input-group"><label>Imagem do Produto (Opcional)</label><input type="file" name="imagem" accept="image/png, image/jpeg, image/gif"></div>
                        <hr style="border-color: #444; margin: 2rem 0;">
                        <div class="input-group">
                            <label>Tipo de Conteúdo (Opcional)</label>
                            <select name="conteudo_tipo">
                                <option value="">Nenhum</option> <option value="link">Link Externo</option> <option value="video">Vídeo (URL)</option> <option value="arquivo">Arquivo (Link)</option> <option value="texto">Texto</option>
                            </select>
                        </div>
                        <div class="input-group"><label>Conteúdo (URL ou Texto)</label><textarea name="conteudo_valor" rows="4"></textarea></div>
                        <div class="input-group actions"><a href="gerenciar_loja.php" class="button cancel">Cancelar</a><button type="submit" class="button">Adicionar Produto</button></div>
                    </form>
                </div>
            </main>
        </div>
    </div>
    <script> document.getElementById('sidebar-toggle').addEventListener('click', function() { document.querySelector('.sidebar').classList.toggle('collapsed'); }); </script>
</body>
</html>