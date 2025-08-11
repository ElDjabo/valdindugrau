<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) {
    header("location: index.php");
    exit;
}
require_once "../config.php";

$admin_id_to_delete = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$current_admin_id = $_SESSION['admin_id'];

if (!$admin_id_to_delete) {
    header("location: gerenciar_admins.php?error=ID de administrador inválido.");
    exit;
}

if ($admin_id_to_delete == $current_admin_id) {
    header("location: gerenciar_admins.php?error=Não pode excluir a sua própria conta de administrador.");
    exit;
}

$conexao->begin_transaction();
try {
    // NOVO: Primeiro, busca o nome do admin para o log
    $stmt_info = $conexao->prepare("SELECT username FROM admin WHERE id = ?");
    $stmt_info->bind_param("i", $admin_id_to_delete);
    $stmt_info->execute();
    $admin = $stmt_info->get_result()->fetch_assoc();
    $username_alvo = $admin['username'] ?? "ID $admin_id_to_delete";
    $stmt_info->close();

    // Agora, exclui o admin
    $sql = "DELETE FROM admin WHERE id = ?";
    if ($stmt = $conexao->prepare($sql)) {
        $stmt->bind_param("i", $admin_id_to_delete);
        if ($stmt->execute() && $stmt->affected_rows > 0) {
            // --- NOVO: Registar a ação no log ---
            $admin_id = $_SESSION['admin_id'];
            $admin_username = $_SESSION['admin_username'];
            $acao = "EXCLUIU_ADMIN";
            $detalhes = "$admin_username excluiu o administrador '$username_alvo' (ID: $admin_id_to_delete).";
            
            $log_stmt = $conexao->prepare("INSERT INTO admin_logs (admin_id, admin_username, acao, detalhes) VALUES (?, ?, ?, ?)");
            $log_stmt->bind_param("isss", $admin_id, $admin_username, $acao, $detalhes);
            $log_stmt->execute();
            $log_stmt->close();
            // --- FIM DO REGISTO ---
        }
        $stmt->close();
    }
    $conexao->commit();
} catch (Exception $e) {
    $conexao->rollback();
    header("location: gerenciar_admins.php?error=Ocorreu um erro ao excluir o administrador.");
    exit;
}

header("location: gerenciar_admins.php?success=Administrador excluído com sucesso!");
exit;
?>