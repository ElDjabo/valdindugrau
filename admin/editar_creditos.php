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
$stmt = $conexao->prepare("SELECT nome, username, creditos FROM usuarios WHERE id = ?");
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
    <title>Gerir Hero Coins - Admin</title>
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
                    <h2>Gerir Hero Coins para <?php echo htmlspecialchars($user['username']); ?></h2>
                    <p style="text-align: center; margin-top: -1rem; margin-bottom: 2rem;">
                        Saldo Atual: <strong style="color: var(--gold);"><i class="fas fa-coins"></i> <?php echo $user['creditos']; ?> Hero Coins</strong>
                    </p>
                    <?php 
                    if(isset($_GET['success'])): echo '<p class="success-message">'.htmlspecialchars($_GET['success']).'</p>'; endif;
                    if(isset($_GET['error'])): echo '<p class="error-message">'.htmlspecialchars($_GET['error']).'</p>'; endif;
                    ?>
                    <form action="processa_creditos.php" method="post" class="login-form">
                        <input type="hidden" name="id" value="<?php echo $user_id; ?>">
                        <div class="input-group">
                            <label for="quantidade">Quantidade de Hero Coins</label>
                            <input type="number" id="quantidade" name="quantidade" placeholder="Ex: 10 ou -5" required>
                        </div>
                        <div class="input-group">
                            <label for="motivo">Motivo (opcional)</label>
                            <input type="text" id="motivo" name="motivo" placeholder="Ex: Bónus de Evento">
                        </div>
                        <div class="input-group actions">
                            <a href="gerenciar_creditos.php" class="button cancel">Cancelar</a>
                            <button type="submit" class="button">Atualizar Hero Coins</button>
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