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
    echo "ID de utilizador inválido.";
    exit;
}

$conexao->begin_transaction();
try {
    // NOVO: Primeiro, busca o nome do utilizador para o log
    $stmt_info = $conexao->prepare("SELECT username FROM usuarios WHERE id = ?");
    $stmt_info->bind_param("i", $user_id);
    $stmt_info->execute();
    $user = $stmt_info->get_result()->fetch_assoc();
    $username_alvo = $user['username'] ?? "ID $user_id";
    $stmt_info->close();

    // Agora, exclui o utilizador
    // Graças ao 'ON DELETE CASCADE' na base de dados, todas as suas transações, etc., serão apagadas.
    $sql = "DELETE FROM usuarios WHERE id = ?";
    if ($stmt = $conexao->prepare($sql)) {
        $stmt->bind_param("i", $user_id);
        
        if ($stmt->execute() && $stmt->affected_rows > 0) {
            // --- NOVO: Registar a ação no log ---
            $admin_id = $_SESSION['admin_id'];
            $admin_username = $_SESSION['admin_username'];
            $acao = "EXCLUIU_UTILIZADOR";
            $detalhes = "$admin_username excluiu o utilizador '$username_alvo' (ID: $user_id) e todos os seus dados.";
            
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

header("location: gerenciar_usuarios.php");
exit;
?>