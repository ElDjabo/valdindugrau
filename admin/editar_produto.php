<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) { header("location: index.php"); exit; }
require_once "../config.php";
$produto_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$produto_id) { die("ID de produto inválido."); }
$stmt = $conexao->prepare("SELECT * FROM loja_produtos WHERE id = ?");
$stmt->bind_param("i", $produto_id);
$stmt->execute();
$produto = $stmt->get_result()->fetch_assoc();
if (!$produto) { die("Produto não encontrado."); }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8"> <title>Editar Produto - Admin</title>
    <link rel="stylesheet" href="admin_style.css"> <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>
        <div class="main-container">
            <?php include 'header.php'; ?>
            <main class="content">
                <div class="form-wrapper">
                    <h2>Editar Produto</h2>
                    <form action="processa_edit_produto.php" method="post" class="login-form" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?php echo $produto['id']; ?>">
                        <input type="hidden" name="imagem_antiga" value="<?php echo htmlspecialchars($produto['imagem_url'] ?? ''); ?>">
                        <div class="input-group"><label>Nome do Produto</label><input type="text" name="nome" value="<?php echo htmlspecialchars($produto['nome'] ?? ''); ?>" required></div>
                        <div class="input-group"><label>Descrição</label><textarea name="descricao" required rows="3"><?php echo htmlspecialchars($produto['descricao'] ?? ''); ?></textarea></div>
                        <div class="input-group"><label>Preço (em Hero Coins)</label><input type="number" name="preco" value="<?php echo htmlspecialchars($produto['preco'] ?? '0'); ?>" required></div>
                        <div class="input-group">
                            <label>Imagem Atual</label>
                            <?php if (!empty($produto['imagem_url'])): ?>
                                <img src="../<?php echo htmlspecialchars($produto['imagem_url']); ?>" alt="Imagem Atual" style="max-width: 150px; border-radius: 8px; margin-bottom: 10px;">
                            <?php else: ?><p style="color: var(--text-secondary); font-size: 0.9rem;">Nenhuma imagem.</p><?php endif; ?>
                            <label for="imagem" style="font-size: 0.9rem; margin-top: 10px;">Substituir Imagem (Opcional)</label>
                            <input type="file" name="imagem" id="imagem" accept="image/png, image/jpeg, image/gif">
                        </div>
                        <hr style="border-color: #444; margin: 2rem 0;">
                        <div class="input-group"><label>Tipo de Conteúdo</label>
                            <select name="conteudo_tipo">
                                <option value="" <?php if(empty($produto['conteudo_tipo'])) echo 'selected'; ?>>Nenhum</option>
                                <option value="link" <?php if($produto['conteudo_tipo'] == 'link') echo 'selected'; ?>>Link Externo</option>
                                <option value="video" <?php if($produto['conteudo_tipo'] == 'video') echo 'selected'; ?>>Vídeo</option>
                                <option value="arquivo" <?php if($produto['conteudo_tipo'] == 'arquivo') echo 'selected'; ?>>Arquivo</option>
                                <option value="texto" <?php if($produto['conteudo_tipo'] == 'texto') echo 'selected'; ?>>Texto</option>
                            </select>
                        </div>
                        <div class="input-group"><label>Conteúdo</label><textarea name="conteudo_valor" rows="4"><?php echo htmlspecialchars($produto['conteudo_valor'] ?? ''); ?></textarea></div>
                        <div class="input-group actions"><a href="gerenciar_loja.php" class="button cancel">Cancelar</a><button type="submit" class="button">Atualizar Produto</button></div>
                    </form>
                </div>
            </main>
        </div>
    </div>
    <script> document.getElementById('sidebar-toggle').addEventListener('click', function() { document.querySelector('.sidebar').classList.toggle('collapsed'); }); </script>
</body>
</html>