<?php
session_name('admin_session');
session_start();

if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) {
    header("location: index.php");
    exit;
}
require_once "../config.php";

// Recebe os dados do formulário
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$nome = trim($_POST['nome']);
$username = trim($_POST['username']);
$senha = $_POST['senha'];

if (!$id || empty($nome) || empty($username)) {
    die("Dados inválidos.");
}

// Se uma nova senha foi fornecida, cria o hash
if (!empty($senha)) {
    $hashed_password = password_hash($senha, PASSWORD_DEFAULT);
    $sql = "UPDATE usuarios SET nome = ?, username = ?, senha = ? WHERE id = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("sssi", $nome, $username, $hashed_password, $id);
} else {
    // Se a senha não foi alterada, atualiza apenas nome e username
    $sql = "UPDATE usuarios SET nome = ?, username = ? WHERE id = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("ssi", $nome, $username, $id);
}

// Executa a query
if ($stmt->execute()) {
    // --- NOVO: Registar a ação no log ---
    $admin_id = $_SESSION['admin_id'];
    $admin_username = $_SESSION['admin_username'];
    $acao = "EDITOU_UTILIZADOR";
    $detalhes = "$admin_username editou o perfil do utilizador '$username' (ID: $id).";
    
    $log_stmt = $conexao->prepare("INSERT INTO admin_logs (admin_id, admin_username, acao, detalhes) VALUES (?, ?, ?, ?)");
    $log_stmt->bind_param("isss", $admin_id, $admin_username, $acao, $detalhes);
    $log_stmt->execute();
    $log_stmt->close();
    // --- FIM DO REGISTO ---

    header("location: gerenciar_usuarios.php");
    exit;
} else {
    echo "Erro ao atualizar utilizador: " . $stmt->error;
}

$stmt->close();
$conexao->close();
?>