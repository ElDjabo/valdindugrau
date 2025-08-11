<?php
// Inicia ou retoma a sessão com um nome específico para o admin
session_name('admin_session');
session_start();

require_once "../config.php";

$username = trim($_POST['username']);
$password = trim($_POST['password']);

if (empty($username) || empty($password)) {
    header("location: index.php?error=Preencha todos os campos");
    exit;
}

$sql = "SELECT id, username, password FROM admin WHERE username = ?";

if ($stmt = $conexao->prepare($sql)) {
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {
        $stmt->bind_result($id, $admin_user, $hashed_password);
        if ($stmt->fetch()) {
            if (password_verify($password, $hashed_password)) {
                // Regenera o ID da sessão por segurança após o login
                session_regenerate_id(true);

                // Define as variáveis de sessão do admin
                $_SESSION["admin_loggedin"] = true;
                $_SESSION["admin_id"] = $id;
                $_SESSION["admin_username"] = $admin_user;
                
                header("location: dashboard.php");
                exit(); // Garante que o script para aqui
            } else {
                header("location: index.php?error=Senha inválida.");
                exit();
            }
        }
    } else {
        header("location: index.php?error=Utilizador admin não encontrado.");
        exit();
    }
    $stmt->close();
}
$conexao->close();
?>