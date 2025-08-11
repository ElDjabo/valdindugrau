<?php
session_start();
require_once "config.php";
header('Content-Type: application/json');

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    http_response_code(401);
    exit;
}

$usuario_id = $_SESSION["id"];
$badges = [];

// Query revertida para buscar APENAS as conquistas que o utilizador já ganhou
$sql = "SELECT B.name, B.description, B.icon 
        FROM user_badges UB 
        JOIN badges B ON UB.badge_id = B.id 
        WHERE UB.user_id = ? 
        ORDER BY UB.date_earned DESC";

if ($stmt = $conexao->prepare($sql)) {
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $badges[] = $row;
    }
    $stmt->close();
}

echo json_encode($badges);
$conexao->close();
?>