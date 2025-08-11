<?php
session_start();
require_once "config.php";
header('Content-Type: application/json');
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) { exit; }

$usuario_id = $_SESSION['id'];
$response = ['my_badges' => [], 'equipped_badge' => null];

// Busca o emblema equipado
$stmt_equipped = $conexao->prepare("SELECT equipped_badge_id FROM usuarios WHERE id = ?");
$stmt_equipped->bind_param("i", $usuario_id);
$stmt_equipped->execute();
$equipped_result = $stmt_equipped->get_result()->fetch_assoc();
$response['equipped_badge'] = $equipped_result['equipped_badge_id'];

// Busca todos os emblemas do inventário
$sql = "SELECT b.id, b.nome, b.descricao, b.icone_classe 
        FROM user_badges_inventory i
        JOIN profile_badges b ON i.badge_id = b.id
        WHERE i.usuario_id = ?
        ORDER BY i.data_compra DESC";

if ($stmt = $conexao->prepare($sql)) {
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while($row = $result->fetch_assoc()){
        $response['my_badges'][] = $row;
    }
}
echo json_encode($response);
$conexao->close();
?>