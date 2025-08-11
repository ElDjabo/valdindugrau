<?php
session_start();
require_once "config.php";

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    exit;
}

$usuario_id = $_SESSION["id"];

// Insere em 'user_notificacoes_vistas' todos os IDs de 'notificacoes' que ainda não existem para este utilizador
$sql = "INSERT INTO user_notificacoes_vistas (usuario_id, notificacao_id)
        SELECT ?, n.id
        FROM notificacoes n
        WHERE NOT EXISTS (
            SELECT 1
            FROM user_notificacoes_vistas unv
            WHERE unv.usuario_id = ? AND unv.notificacao_id = n.id
        )";

if ($stmt = $conexao->prepare($sql)) {
    $stmt->bind_param("ii", $usuario_id, $usuario_id);
    $stmt->execute();
    $stmt->close();
}
$conexao->close();

http_response_code(204); // Resposta de sucesso sem conteúdo