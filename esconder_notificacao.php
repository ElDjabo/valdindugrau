<?php
session_start();
require_once "config.php";

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    http_response_code(401);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$notificacao_id = $data['notification_id'] ?? null;
$usuario_id = $_SESSION["id"];

if ($notificacao_id && is_numeric($notificacao_id)) {
    // Primeiro, verifica se já não está escondida para evitar duplicados
    $sql_check = "SELECT id FROM user_hidden_notifications WHERE usuario_id = ? AND notificacao_id = ?";
    $stmt_check = $conexao->prepare($sql_check);
    $stmt_check->bind_param("ii", $usuario_id, $notificacao_id);
    $stmt_check->execute();
    $stmt_check->store_result();

    if ($stmt_check->num_rows === 0) {
        $sql_insert = "INSERT INTO user_hidden_notifications (usuario_id, notificacao_id) VALUES (?, ?)";
        if ($stmt_insert = $conexao->prepare($sql_insert)) {
            $stmt_insert->bind_param("ii", $usuario_id, $notificacao_id);
            if ($stmt_insert->execute()) {
                // Também marca como "vista" para que não conte no badge
                $sql_mark_read = "INSERT IGNORE INTO user_notificacoes_vistas (usuario_id, notificacao_id) VALUES (?, ?)";
                $stmt_read = $conexao->prepare($sql_mark_read);
                $stmt_read->bind_param("ii", $usuario_id, $notificacao_id);
                $stmt_read->execute();
                
                echo json_encode(['success' => true]);
            }
        }
    } else {
        // Já está escondida, retorna sucesso na mesma
        echo json_encode(['success' => true]);
    }
} else {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'ID da notificação inválido.']);
}

$conexao->close();
?>