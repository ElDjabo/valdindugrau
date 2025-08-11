<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) {
    header("location: index.php");
    exit;
}
require_once "../config.php";
$user_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$user_id) {
    die("ID de utilizador inválido.");
}
$stmt = $conexao->prepare("SELECT nome, username FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
if (!$user) {
    die("Utilizador não encontrado.");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Utilizador - Admin</title>
    <link rel="stylesheet" href="admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>
        <div class="main-container">
            <?php include 'header.php'; ?>
            <main class="content">
                <div class="form-wrapper">
                    <h2>Editar Utilizador</h2>
                    <form action="processa_edicao_usuario.php" method="post" class="login-form">
                        <input type="hidden" name="id" value="<?php echo $user_id; ?>">
                        <div class="input-group">
                            <label>Nome</label>
                            <input type="text" name="nome" value="<?php echo htmlspecialchars($user['nome']); ?>" required>
                        </div>
                        <div class="input-group">
                            <label>Username</label>
                            <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required minlength="6">
                        </div>
                        <div class="input-group">
                            <label>Nova Senha (Opcional)</label>
                            <input type="password" name="senha">
                        </div>
                        <div class="input-group actions">
                            <a href="gerenciar_usuarios.php" class="button cancel">Cancelar</a>
                            <button type="submit" class="button">Atualizar</button>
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
    </script>
</body>
</html>