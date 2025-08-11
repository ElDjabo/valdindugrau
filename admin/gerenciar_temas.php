<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) {
    header("location: index.php");
    exit;
}
require_once "../config.php";

// Lógica de salvar/editar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_theme'])) {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $nome = trim($_POST['nome']);
    $descricao = trim($_POST['descricao']);
    $css_file_url = trim($_POST['css_file_url']);
    $imagem_antiga = trim($_POST['imagem_antiga']);
    $imagem_path = $imagem_antiga;

    // Lógica de upload da imagem de preview (igual à anterior)
    if (isset($_FILES['imagem_preview']) && $_FILES['imagem_preview']['error'] == 0) {
        $upload_dir = '../uploads/themes/';
        if (!is_dir($upload_dir)) { mkdir($upload_dir, 0755, true); }
        $file_extension = pathinfo($_FILES['imagem_preview']['name'], PATHINFO_EXTENSION);
        $unique_filename = 'theme_preview_' . time() . '.' . $file_extension;
        $target_file = $upload_dir . $unique_filename;
        if (move_uploaded_file($_FILES['imagem_preview']['tmp_name'], $target_file)) {
            if ($imagem_antiga && file_exists('../' . $imagem_antiga)) { unlink('../' . $imagem_antiga); }
            $imagem_path = 'uploads/themes/' . $unique_filename;
        }
    }

    if ($id) { // Editar
        $stmt = $conexao->prepare("UPDATE themes SET nome=?, descricao=?, imagem_preview_url=?, css_file_url=? WHERE id=?");
        $stmt->bind_param("ssssi", $nome, $descricao, $imagem_path, $css_file_url, $id);
    } else { // Criar
        $stmt = $conexao->prepare("INSERT INTO themes (nome, descricao, imagem_preview_url, css_file_url) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nome, $descricao, $imagem_path, $css_file_url);
    }
    $stmt->execute();
    header("location: gerenciar_temas.php");
    exit;
}

$temas = $conexao->query("SELECT * FROM themes ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8"> <title>Gerir Temas - Admin</title>
    <link rel="stylesheet" href="admin_style.css"> <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>
        <div class="main-container">
            <?php include 'header.php'; ?>
            <main class="content">
                <h2><i class="fas fa-palette"></i> Gerir Temas</h2>
                <div class="form-wrapper" style="max-width: 800px; margin-bottom: 2rem;">
                    <h3>Adicionar / Editar Tema</h3>
                    <form action="gerenciar_temas.php" method="post" class="login-form" enctype="multipart/form-data">
                        <input type="hidden" name="id" id="theme_id">
                        <input type="hidden" name="imagem_antiga" id="imagem_antiga">
                        <div class="input-group"><label>Nome do Tema</label><input type="text" id="nome" name="nome" required></div>
                        <div class="input-group"><label>Descrição</label><textarea id="descricao" name="descricao" rows="3" required></textarea></div>
                        <div class="input-group"><label>Imagem de Preview</label><input type="file" name="imagem_preview" accept="image/*"></div>
                        <div class="input-group"><label>Caminho para o Ficheiro CSS</label><input type="text" id="css_file_url" name="css_file_url" required placeholder="Ex: css/themes/samurai.css"></div>
                        <div class="input-group actions"><button type="submit" name="save_theme" class="button">Salvar Tema</button></div>
                    </form>
                </div>
                <h3>Temas Disponíveis</h3>
                <div class="table-container">
                    <table id="data-table">
                        <thead><tr><th>Preview</th><th>Nome</th><th>Ações</th></tr></thead>
                        <tbody>
                            <?php while($tema = $temas->fetch_assoc()): ?>
                            <tr>
                                <td><img src="../<?php echo htmlspecialchars($tema['imagem_preview_url']); ?>" style="width: 100px; border-radius: 5px;"></td>
                                <td><?php echo htmlspecialchars($tema['nome']); ?></td>
                                <td class="actions">
                                   <a href="#" class="edit-btn" data-tema='<?php echo json_encode($tema, JSON_HEX_APOS); ?>' title="Editar"><i class="fas fa-edit"></i></a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </div>
    <script>
        document.querySelectorAll('.edit-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const tema = JSON.parse(this.dataset.tema);
                document.getElementById('theme_id').value = tema.id;
                document.getElementById('nome').value = tema.nome;
                document.getElementById('descricao').value = tema.descricao;
                document.getElementById('css_file_url').value = tema.css_file_url;
                document.getElementById('imagem_antiga').value = tema.imagem_preview_url;
                window.scrollTo(0, 0);
            });
        });
    </script>
</body>
</html>