<?php
session_start();
require_once "config.php";
header('Content-Type: application/json');

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    echo json_encode(['success' => false, 'message' => 'Não autenticado.']);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$action = $data['action'] ?? null;
$target_id = filter_var($data['target_id'] ?? null, FILTER_VALIDATE_INT);
$user_id = $_SESSION['id'];

if (!$action || !$target_id || $target_id == $user_id) {
    echo json_encode(['success' => false, 'message' => 'Ação inválida.']);
    exit;
}

$user_one = min($user_id, $target_id);
$user_two = max($user_id, $target_id);

$conexao->begin_transaction();
try {
    switch ($action) {
        case 'add':
            // Insere o pedido de amizade
            $stmt_add = $conexao->prepare("INSERT INTO friendships (user_one_id, user_two_id, status, action_user_id) VALUES (?, ?, 'pending', ?)");
            $stmt_add->bind_param("iii", $user_one, $user_two, $user_id);
            $stmt_add->execute();

            // Cria um alerta para o utilizador que recebeu o pedido
            $stmt_alert = $conexao->prepare("INSERT INTO user_alerts (user_id, type, from_user_id) VALUES (?, 'friend_request', ?)");
            $stmt_alert->bind_param("ii", $target_id, $user_id);
            $stmt_alert->execute();
            
            echo json_encode(['success' => true, 'message' => 'Pedido de amizade enviado!']);
            break;

        case 'cancel':
        case 'remove':
        case 'decline':
            // Apaga o registo de amizade/pedido
            $stmt_delete = $conexao->prepare("DELETE FROM friendships WHERE user_one_id = ? AND user_two_id = ?");
            $stmt_delete->bind_param("ii", $user_one, $user_two);
            $stmt_delete->execute();

            // Apaga o alerta correspondente
            $stmt_delete_alert = $conexao->prepare("DELETE FROM user_alerts WHERE (user_id = ? AND from_user_id = ?) OR (user_id = ? AND from_user_id = ?)");
            $stmt_delete_alert->bind_param("iiii", $user_id, $target_id, $target_id, $user_id);
            $stmt_delete_alert->execute();
            
            echo json_encode(['success' => true, 'message' => 'Ação concluída.']);
            break;

        case 'accept':
            // Aceita o pedido de amizade
            $stmt_accept = $conexao->prepare("UPDATE friendships SET status = 'accepted', action_user_id = ? WHERE user_one_id = ? AND user_two_id = ?");
            $stmt_accept->bind_param("iii", $user_id, $user_one, $user_two);
            $stmt_accept->execute();

            // Apaga o alerta de pedido de amizade
            $stmt_delete_alert = $conexao->prepare("DELETE FROM user_alerts WHERE user_id = ? AND from_user_id = ? AND type = 'friend_request'");
            $stmt_delete_alert->bind_param("ii", $user_id, $target_id);
            $stmt_delete_alert->execute();

            echo json_encode(['success' => true, 'message' => 'Pedido de amizade aceite!']);
            break;
        
        default:
            throw new Exception('Ação desconhecida.');
    }
    $conexao->commit();
} catch (Exception $e) {
    $conexao->rollback();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
$conexao->close();
?>