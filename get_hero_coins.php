<?php
session_start();
require_once "config.php";
header('Content-Type: application/json');

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    echo json_encode(["error" => "Não autorizado."]);
    exit;
}

$usuario_id = $_SESSION["id"];
$creditos = 0;

$stmt = $conexao->prepare("SELECT creditos FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
if ($user = $result->fetch_assoc()) {
    $creditos = $user['creditos'];
}
$stmt->close();
$conexao->close();

// ALTERADO: A chave no JSON agora é 'hero_coins' para maior clareza
echo json_encode(["hero_coins" => $creditos]);
?>