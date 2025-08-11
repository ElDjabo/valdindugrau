<?php
session_start();
require_once "config.php";
header('Content-Type: application/json');

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    echo json_encode(['count' => 0, 'alerts' => []]);
    exit;
}

$usuario_id = $_SESSION["id"];
$alerts = [];

// 1. Buscar notificações globais não lidas do admin
$sql_global = "SELECT n.id, n.titulo, n.data_criacao, 'global' as type FROM notificacoes n LEFT JOIN user_notificacoes_vistas unv ON n.id = unv.notificacao_id AND unv.usuario_id = ? WHERE unv.id IS NULL ORDER BY n.id DESC";
$stmt_global = $conexao->prepare($sql_global);
$stmt_global->bind_param("i", $usuario_id);
$stmt_global->execute();
$result_global = $stmt_global->get_result();
while ($row = $result_global->fetch_assoc()) {
    $alerts[] = $row;
}
$stmt_global->close();

// 2. Buscar NOVOS alertas de pedidos de amizade
$sql_friends = "SELECT a.id, CONCAT(u.username, ' enviou um pedido de amizade.') as titulo, a.created_at as data_criacao, 'friend_request' as type FROM user_alerts a JOIN usuarios u ON a.from_user_id = u.id WHERE a.user_id = ? AND a.is_read = 0 AND a.type = 'friend_request' ORDER BY a.id DESC";
$stmt_friends = $conexao->prepare($sql_friends);
$stmt_friends->bind_param("i", $usuario_id);
$stmt_friends->execute();
$result_friends = $stmt_friends->get_result();
while ($row = $result_friends->fetch_assoc()) {
    $alerts[] = $row;
}
$stmt_friends->close();

// 3. Ordenar todos os alertas por data
usort($alerts, function($a, $b) {
    return strtotime($b['data_criacao']) - strtotime($a['data_criacao']);
});

// 4. Limitar o número de alertas e contar o total
$alerts_for_dropdown = array_slice($alerts, 0, 5);
$total_unread_count = count($alerts);

echo json_encode(['count' => $total_unread_count, 'alerts' => $alerts_for_dropdown]);
$conexao->close();
?>