<?php
session_start();
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
        header("location: index.php");
        exit;
    }

    $user_id = $_SESSION["id"];
    $nome = trim($_POST['nome']);
    $username = trim($_POST['username']);
    $sobre_mim = trim($_POST['sobre_mim']) ?: null;
    $foto_antiga = $_POST['foto_antiga'] ?? null;
    $is_profile_public = filter_input(INPUT_POST, 'is_profile_public', FILTER_VALIDATE_INT);

    if (empty($nome) || empty($username)) {
        $_SESSION['password_error'] = "Nome e nome de utilizador não podem estar vazios.";
        header("location: perfil.php#settings");
        exit;
    }
    
    $stmt_check_user = $conexao->prepare("SELECT id FROM usuarios WHERE username = ? AND id != ?");
    $stmt_check_user->bind_param("si", $username, $user_id);
    $stmt_check_user->execute();
    if ($stmt_check_user->get_result()->num_rows > 0) {
        $_SESSION['password_error'] = "Este nome de utilizador já está em uso.";
        header("location: perfil.php#settings");
        exit;
    }
    $stmt_check_user->close();

    $foto_perfil_path = $foto_antiga;
    if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] == 0) {
        // ... (lógica de upload de foto igual à versão anterior) ...
    }

    $stmt_update_user = $conexao->prepare("UPDATE usuarios SET nome = ?, username = ?, sobre_mim = ?, foto_perfil = ?, is_profile_public = ? WHERE id = ?");
    $stmt_update_user->bind_param("ssssii", $nome, $username, $sobre_mim, $foto_perfil_path, $is_profile_public, $user_id);
    $stmt_update_user->execute();
    $stmt_update_user->close();

    $_SESSION["nome"] = $nome;
    $_SESSION["username"] = $username;

    // ... (lógica de atualização de senha igual à versão anterior) ...
    
    $_SESSION['config_success'] = "Dados atualizados com sucesso!";
    header("location: perfil.php#settings");
    exit;
}
$conexao->close();
?>