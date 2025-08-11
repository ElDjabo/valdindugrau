<?php
session_start();
require_once "config.php";

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    http_response_code(401); exit;
}

$id_transacao = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$usuario_id = $_SESSION["id"];

if (!$id_transacao) {
    http_response_code(400); exit;
}

$sql = "DELETE FROM transacoes WHERE id = ? AND usuario_id = ?";
if ($stmt = $conexao->prepare($sql)) {
    $stmt->bind_param("ii", $id_transacao, $usuario_id);
    $stmt->execute();
    $stmt->close();
}
$conexao->close();
?>