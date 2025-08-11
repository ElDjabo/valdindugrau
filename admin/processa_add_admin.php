<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) {
    header("location: index.php");
    exit;
}
require_once "../config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        header("location: gerenciar_admins.php?error=Nome de utilizador e senha são obrigatórios.");
        exit;
    }

    // Verificar se o admin já existe
    $sql_check = "SELECT id FROM admin WHERE username = ?";
    if ($stmt_check = $conexao->prepare($sql_check)) {
        $stmt_check->bind_param("s", $username);
        $stmt_check->execute();
        $stmt_check->store_result();
        if ($stmt_check->num_rows > 0) {
            header("location: gerenciar_admins.php?error=Este nome de administrador já existe.");
            exit;
        }
        $stmt_check->close();
    }

    // Hash da senha e inserção no banco
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $sql_insert = "INSERT INTO admin (username, password) VALUES (?, ?)";
    if ($stmt_insert = $conexao->prepare($sql_insert)) {
        $stmt_insert->bind_param("ss", $username, $hashed_password);
        if ($stmt_insert->execute()) {
            // --- NOVO: Registar a ação no log ---
            $admin_id = $_SESSION['admin_id'];
            $admin_username = $_SESSION['admin_username'];
            $acao = "ADICIONOU_ADMIN";
            $detalhes = "$admin_username adicionou um novo administrador: '$username'.";
            
            $log_stmt = $conexao->prepare("INSERT INTO admin_logs (admin_id, admin_username, acao, detalhes) VALUES (?, ?, ?, ?)");
            $log_stmt->bind_param("isss", $admin_id, $admin_username, $acao, $detalhes);
            $log_stmt->execute();
            $log_stmt->close();
            // --- FIM DO REGISTO ---

            header("location: gerenciar_admins.php?success=Administrador adicionado com sucesso!");
        } else {
            header("location: gerenciar_admins.php?error=Ocorreu um erro ao adicionar o administrador.");
        }
        $stmt_insert->close();
    }
    $conexao->close();
}
?>