<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) {
    header("location: index.php");
    exit;
}
require_once "../config.php";

// Usa $_REQUEST para aceitar tanto POST (do formulário) quanto GET (dos links da tabela)
$action = $_REQUEST['action'] ?? null;

// Função para redirecionar com uma mensagem de feedback
function redirect_with_message($message, $type = 'success') {
    header("location: gerenciar_assinaturas.php?$type=" . urlencode($message));
    exit;
}

// --- LÓGICA PARA ADICIONAR ASSINATURA MANUALMENTE (via POST) ---
if ($action === 'add_subscription' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
    $plan_id = filter_input(INPUT_POST, 'plan_id', FILTER_VALIDATE_INT);

    if (!$user_id || !$plan_id) {
        redirect_with_message("Utilizador ou plano inválido.", 'error');
    }

    $plan_stmt = $conexao->prepare("SELECT duration_days FROM plans WHERE id = ?");
    $plan_stmt->bind_param("i", $plan_id);
    $plan_stmt->execute();
    $plan = $plan_stmt->get_result()->fetch_assoc();
    $plan_stmt->close();

    if (!$plan) {
        redirect_with_message("Plano não encontrado.", 'error');
    }

    $duration_days = $plan['duration_days'];
    $start_date = date('Y-m-d H:i:s');
    $expiration_date = date('Y-m-d H:i:s', strtotime("+$duration_days days"));
    
    $insert_stmt = $conexao->prepare("INSERT INTO subscriptions (user_id, plan_id, start_date, expiration_date, status) VALUES (?, ?, ?, ?, 'active')");
    $insert_stmt->bind_param("iiss", $user_id, $plan_id, $start_date, $expiration_date);
    
    if($insert_stmt->execute()){
        redirect_with_message("Assinatura adicionada manualmente com sucesso!");
    } else {
        redirect_with_message("Erro ao adicionar a assinatura.", 'error');
    }
    exit;
}

// --- LÓGICA PARA AÇÕES NA TABELA (via GET) ---
$subscription_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$action || !$subscription_id) {
    redirect_with_message("Ação inválida.", 'error');
}

switch ($action) {
    case 'activate':
        $stmt = $conexao->prepare("UPDATE subscriptions SET status = 'active' WHERE id = ? AND status = 'pending'");
        $stmt->bind_param("i", $subscription_id);
        $stmt->execute();
        if ($stmt->affected_rows > 0) {
            redirect_with_message("Assinatura ativada manualmente com sucesso!");
        } else {
            redirect_with_message("Não foi possível ativar a assinatura.", 'error');
        }
        break;

    case 'cancel':
        $stmt = $conexao->prepare("UPDATE subscriptions SET status = 'canceled' WHERE id = ? AND status = 'active'");
        $stmt->bind_param("i", $subscription_id);
        $stmt->execute();
        if ($stmt->affected_rows > 0) {
            redirect_with_message("Assinatura cancelada com sucesso.");
        } else {
            redirect_with_message("Não foi possível cancelar a assinatura.", 'error');
        }
        break;

    case 'add_days':
        $days_to_add = filter_input(INPUT_GET, 'days', FILTER_VALIDATE_INT);
        if (!$days_to_add) {
            redirect_with_message("Número de dias inválido.", 'error');
        }
        $stmt = $conexao->prepare("UPDATE subscriptions SET expiration_date = DATE_ADD(expiration_date, INTERVAL ? DAY) WHERE id = ? AND status = 'active'");
        $stmt->bind_param("ii", $days_to_add, $subscription_id);
        $stmt->execute();
        if ($stmt->affected_rows > 0) {
            redirect_with_message("$days_to_add dias adicionados com sucesso à assinatura!");
        } else {
            redirect_with_message("Não foi possível adicionar dias à assinatura.", 'error');
        }
        break;

    default:
        redirect_with_message("Ação desconhecida.", 'error');
        break;
}

$conexao->close();
// Adicionado o redirecionamento final como uma segurança, caso nenhuma ação seja executada.
redirect_with_message("Ação concluída.", 'success');
?>