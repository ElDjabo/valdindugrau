<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) { exit; }
require_once "../config.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id) {
    $conexao->begin_transaction();
    try {
        // NOVO: Primeiro, busca o nome do produto para o log
        $stmt_info = $conexao->prepare("SELECT nome FROM loja_produtos WHERE id = ?");
        $stmt_info->bind_param("i", $id);
        $stmt_info->execute();
        $produto = $stmt_info->get_result()->fetch_assoc();
        $nome_produto = $produto['nome'] ?? "ID $id";
        $stmt_info->close();

        // Agora, exclui o produto
        $sql = "DELETE FROM loja_produtos WHERE id = ?";
        if ($stmt = $conexao->prepare($sql)) {
            $stmt->bind_param("i", $id);
            if ($stmt->execute() && $stmt->affected_rows > 0) {
                // --- NOVO: Registar a ação no log ---
                $admin_id = $_SESSION['admin_id'];
                $admin_username = $_SESSION['admin_username'];
                $acao = "EXCLUIU_PRODUTO";
                $detalhes = "$admin_username excluiu o produto '$nome_produto' (ID: $id).";
                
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
        // Pode adicionar um log de erro aqui, se desejar
    }
}
header("location: gerenciar_loja.php");
exit;
?>