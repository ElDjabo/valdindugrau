<?php
session_name('admin_session');
session_start();
require_once "../config.php";
header('Content-Type: application/json');

if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) {
    echo json_encode(['online_users' => 0]);
    exit;
}

// Conta utilizadores cuja última atividade foi nos últimos 5 minutos
$sql = "SELECT COUNT(id) as online_count FROM usuarios WHERE last_activity > NOW() - INTERVAL 5 MINUTE";
$result = $conexao->query($sql);
$data = $result->fetch_assoc();

echo json_encode(['online_users' => (int)$data['online_count']]);
$conexao->close();
?>