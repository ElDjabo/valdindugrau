<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) { exit; }
require_once "../config.php";

$metodo = null;
$page_title = "Adicionar Novo Método";
if (isset($_GET['id'])) {
    $metodo_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if ($metodo_id) {
        $stmt = $conexao->prepare("SELECT * FROM metodos WHERE id = ?");
        $stmt->bind_param("i", $metodo_id);
        $stmt->execute();
        $metodo = $stmt->get_result()->fetch_assoc();
        $page_title = "Editar Método";
    }
}
$planos = $conexao->query("SELECT id, name FROM plans WHERE active = 1 ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8"> <title><?php echo $page_title; ?> - Admin</title>
    <link rel="stylesheet" href="admin_style.css"> <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>
        <div class="main-container">
            <?php include 'header.php'; ?>
            <main class="content">
                <div class="form-wrapper" style="max-width: 900px;">
                    <h2><?php echo $page_title; ?></h2>
                    <form action="processa_metodo.php" method="post" class="login-form">
                        <input type="hidden" name="metodo_id" value="<?php echo $metodo['id'] ?? ''; ?>">
                        <div class="input-group"><label>Título do Método</label><input type="text" name="titulo" value="<?php echo htmlspecialchars($metodo['titulo'] ?? ''); ?>" required></div>
                        <div class="input-group"><label>Resumo (Aparece na lista principal)</label><textarea name="resumo" rows="3" required><?php echo htmlspecialchars($metodo['resumo'] ?? ''); ?></textarea></div>
                        <div class="input-group"><label>Conteúdo Completo (Pode usar HTML)</label><textarea name="conteudo" rows="15" placeholder="Escreva o seu conteúdo aqui..."><?php echo htmlspecialchars($metodo['conteudo'] ?? ''); ?></textarea></div>
                        <div class="input-group">
                            <label>Plano Necessário para Aceder</label>
                            <select name="plan_id_necessario" required>
                                <option value="">Selecione um plano</option>
                                <?php while($plano = $planos->fetch_assoc()): ?>
                                    <option value="<?php echo $plano['id']; ?>" <?php if(isset($metodo) && $metodo['plan_id_necessario'] == $plano['id']) echo 'selected'; ?>>
                                        <?php echo htmlspecialchars($plano['name']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="input-group actions">
                            <a href="gerenciar_metodos.php" class="button cancel">Cancelar</a>
                            <button type="submit" name="save_metodo" class="button">Salvar Método</button>
                        </div>
                    </form>
                </div>
            </main>
        </div>
    </div>
</body>
</html>