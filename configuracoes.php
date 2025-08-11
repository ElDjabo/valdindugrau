<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: index.php");
    exit;
}
require_once "config.php";

$stmt = $conexao->prepare("SELECT nome, username FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $_SESSION["id"]);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <title>Configurações - Hero Métodos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="favicon.png" type="image/png">
    <link rel="stylesheet" href="./css/style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    
    <?php include 'menu.php'; ?>

    <main class="container">
        <div class="settings-container">
            <h2>Configurações da Conta</h2>
            
            <?php 
            if(isset($_GET['success'])): 
                echo '<p class="success-message" style="background: var(--green); color: var(--white); padding: 1rem; border-radius: .5rem; text-align: center; margin-bottom: 1.5rem;">'.htmlspecialchars($_GET['success']).'</p>';
            endif;
            if(isset($_GET['error'])):
                echo '<p class="error-message" style="background: var(--red); color: var(--white); padding: 1rem; border-radius: .5rem; text-align: center; margin-bottom: 1.5rem;">'.htmlspecialchars($_GET['error']).'</p>';
            endif;
            ?>

            <form action="processa_configuracoes.php" method="post" class="settings-form">
                <h3>Editar Perfil</h3>
                <div class="input-group">
                    <label for="nome">Nome Completo</label>
                    <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($user['nome']); ?>" required>
                </div>
                <div class="input-group">
                    <label for="username">Nome de Utilizador</label>
                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required minlength="6">
                </div>
                
                <hr class="form-divider">

                <h3>Alterar Senha</h3>
                <div class="input-group">
                    <label for="current_password">Senha Atual</label>
                    <input type="password" id="current_password" name="current_password">
                    <small class="help">Deixe em branco, juntamente com os campos de nova senha, se não quiser alterá-la.</small>
                </div>
                <div class="input-group">
                    <label for="new_password">Nova Senha</label>
                    <input type="password" id="new_password" name="new_password" minlength="6">
                </div>
                <div class="input-group">
                    <label for="confirm_new_password">Confirmar Nova Senha</label>
                    <input type="password" id="confirm_new_password" name="confirm_new_password">
                </div>

                <div class="input-group actions">
                    <button type="submit" class="button">Salvar Alterações</button>
                </div>
            </form>
        </div>
    </main>
    <footer>
        <p>Desenvolvido por <a href="https://t.me/herometodosfree" target="_blank">Hero Métodos</a> 💜</p>
    </footer>
    <script src="./js/menu.js"></script>
</body>
</html>