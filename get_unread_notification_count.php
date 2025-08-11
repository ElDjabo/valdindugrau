<?php
session_start();
require_once "config.php";
header('Content-Type: application/json');

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    http_response_code(401);
    exit;
}

$usuario_id = $_SESSION["id"];
$count = 0;

$sql = "SELECT COUNT(n.id) 
        FROM notificacoes n
        LEFT JOIN user_notificacoes_vistas unv ON n.id = unv.notificacao_id AND unv.usuario_id = ?
        WHERE unv.id IS NULL";

if ($stmt = $conexao->prepare($sql)) {
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $stmt->close();
}

echo json_encode(['unread_count' => $count]);
$conexao->close();