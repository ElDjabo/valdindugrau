<?php
session_start();
require_once "config.php";
header('Content-Type: application/json');

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    http_response_code(401);
    exit;
}

$limit = 5; // Define o número de notificações a serem exibidas no painel
$notificacoes = [];

$sql = "SELECT titulo, data_criacao FROM notificacoes ORDER BY id DESC LIMIT ?";

if ($stmt = $conexao->prepare($sql)) {
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $notificacoes[] = $row;
    }
    $stmt->close();
}

echo json_encode($notificacoes);
$conexao->close();
?>