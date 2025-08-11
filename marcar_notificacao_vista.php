<?php
session_start();
require_once "config.php";
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) { exit; }

$data = json_decode(file_get_contents("php://input"), true);
$notificacao_id = $data['notificacao_id'] ?? null;
$usuario_id = $_SESSION["id"];

if ($notificacao_id) {
    // Insere o registo ignorando erros caso a notificação já tenha sido marcada como vista
    $sql = "INSERT IGNORE INTO user_notificacoes_vistas (usuario_id, notificacao_id) VALUES (?, ?)";
    if ($stmt = $conexao->prepare($sql)) {
        $stmt->bind_param("ii", $usuario_id, $notificacao_id);
        $stmt->execute();
        $stmt->close();
    }
}
$conexao->close();
?>