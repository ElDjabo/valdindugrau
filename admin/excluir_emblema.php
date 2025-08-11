<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) { exit; }
require_once "../config.php";

$badge_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$badge_id) {
    header("location: gerenciar_emblemas.php?error=ID inválido");
    exit;
}

$conexao->begin_transaction();
try {
    // Primeiro, busca o nome do emblema para o log
    $stmt_info = $conexao->prepare("SELECT nome FROM profile_badges WHERE id = ?");
    $stmt_info->bind_param("i", $badge_id);
    $stmt_info->execute();
    $emblema = $stmt_info->get_result()->fetch_assoc();
    $nome_emblema = $emblema['nome'] ?? "ID $badge_id";
    $stmt_info->close();

    // Desequipa o emblema de todos os utilizadores
    $sql_unequip = "UPDATE usuarios SET equipped_badge_id = NULL WHERE equipped_badge_id = ?";
    $stmt_unequip = $conexao->prepare($sql_unequip);
    $stmt_unequip->bind_param("i", $badge_id);
    $stmt_unequip->execute();
    $stmt_unequip->close();

    // Exclui o emblema da tabela principal
    $sql_delete = "DELETE FROM profile_badges WHERE id = ?";
    if ($stmt_delete = $conexao->prepare($sql_delete)) {
        $stmt_delete->bind_param("i", $badge_id);
        if ($stmt_delete->execute() && $stmt_delete->affected_rows > 0) {
            // --- NOVO: Registar a ação no log ---
            $admin_id = $_SESSION['admin_id'];
            $admin_username = $_SESSION['admin_username'];
            $acao = "EXCLUIU_EMBLEMA";
            $detalhes = "$admin_username excluiu o emblema '$nome_emblema' (ID: $badge_id).";
            
            $log_stmt = $conexao->prepare("INSERT INTO admin_logs (admin_id, admin_username, acao, detalhes) VALUES (?, ?, ?, ?)");
            $log_stmt->bind_param("isss", $admin_id, $admin_username, $acao, $detalhes);
            $log_stmt->execute();
            $log_stmt->close();
            // --- FIM DO REGISTO ---
        }
        $stmt_delete->close();
    }
    
    $conexao->commit();
} catch (Exception $e) {
    $conexao->rollback();
    header("location: gerenciar_emblemas.php?error=Não foi possível excluir o emblema.");
    exit;
}

header("location: gerenciar_emblemas.php?success=Emblema excluído com sucesso");
exit;
?>