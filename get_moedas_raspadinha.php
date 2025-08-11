<?php
session_start();
require_once "config.php";
header('Content-Type: application/json');

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    echo json_encode(["error" => "Não autorizado."]);
    exit;
}

$usuario_id = $_SESSION["id"];
$creditos = 0; // Nome da coluna agora é 'creditos'

$stmt = $conexao->prepare("SELECT creditos FROM usuarios WHERE id = ?"); // Consulta a coluna 'creditos'
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
if ($user = $result->fetch_assoc()) {
    $creditos = $user['creditos'];
}
$stmt->close();
$conexao->close();

echo json_encode(["moeda_raspadinha" => $creditos]); // Mantém a chave 'moeda_raspadinha' no JSON para compatibilidade JS
?>