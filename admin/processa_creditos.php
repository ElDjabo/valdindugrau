<?php
session_name('admin_session');
session_start();

if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) {
    header("location: index.php");
    exit;
}
require_once "../config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $quantidade = filter_input(INPUT_POST, 'quantidade', FILTER_VALIDATE_INT);
    $motivo = trim($_POST['motivo']); 

    if (!$user_id || $quantidade === false || $quantidade === null) {
        header("location: gerenciar_creditos.php?error=Dados inválidos.");
        exit;
    }

    // Iniciar transação para garantir que a operação seja atómica
    $conexao->begin_transaction();

    try {
        // 1. Obter informações do utilizador-alvo para o log
        $stmt_user_info = $conexao->prepare("SELECT username, creditos FROM usuarios WHERE id = ? FOR UPDATE");
        $stmt_user_info->bind_param("i", $user_id);
        $stmt_user_info->execute();
        $user_data = $stmt_user_info->get_result()->fetch_assoc();
        if (!$user_data) {
            throw new Exception("Utilizador não encontrado.");
        }
        $username_alvo = $user_data['username'];
        $saldo_anterior = $user_data['creditos'];
        $stmt_user_info->close();
        
        // 2. Calcular novo saldo
        $novo_saldo = $saldo_anterior + $quantidade;

        // 3. Atualizar saldo na tabela 'usuarios'
        $stmt_update = $conexao->prepare("UPDATE usuarios SET creditos = ? WHERE id = ?");
        $stmt_update->bind_param("ii", $novo_saldo, $user_id);
        $stmt_update->execute();
        $stmt_update->close();

        // --- NOVO: Registar a ação no log de atividades do admin ---
        $admin_id = $_SESSION['admin_id'];
        $admin_username = $_SESSION['admin_username'];
        $acao = "GERIR_MOEDAS";
        $detalhes = "$admin_username adicionou/removeu $quantidade moedas para o utilizador '$username_alvo'. Motivo: " . ($motivo ?: 'N/A');
        
        $log_stmt = $conexao->prepare("INSERT INTO admin_logs (admin_id, admin_username, acao, detalhes) VALUES (?, ?, ?, ?)");
        $log_stmt->bind_param("isss", $admin_id, $admin_username, $acao, $detalhes);
        $log_stmt->execute();
        $log_stmt->close();
        // --- FIM DO REGISTO ---

        $conexao->commit(); // Confirmar a operação

        header("location: gerenciar_creditos.php?success=Hero Coins atualizadas com sucesso para o utilizador " . htmlspecialchars($username_alvo) . "!");
        exit;

    } catch (Exception $e) {
        $conexao->rollback(); // Reverter em caso de erro
        error_log("Erro ao gerir créditos para user ID " . $user_id . ": " . $e->getMessage());
        header("location: gerenciar_creditos.php?error=Erro ao atualizar Hero Coins.");
        exit;
    }
} else {
    header("location: gerenciar_creditos.php");
    exit;
}
$conexao->close();
?>