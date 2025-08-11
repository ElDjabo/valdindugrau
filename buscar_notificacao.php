<?php
session_start();
require_once "config.php";
header('Content-Type: application/json');
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) { exit; }

$usuario_id = $_SESSION["id"];

// SQL MODIFICADO: Adiciona uma condição de tempo.
// Apenas notificações criadas nos últimos 35 segundos serão consideradas para o modal.
$sql = "SELECT n.id, n.titulo, n.mensagem, n.imagem_url, n.link_url
        FROM notificacoes n
        LEFT JOIN user_notificacoes_vistas unv ON n.id = unv.notificacao_id AND unv.usuario_id = ?
        WHERE unv.id IS NULL 
          AND n.ativo = 1
          AND n.data_criacao >= NOW() - INTERVAL 35 SECOND
        ORDER BY n.id DESC
        LIMIT 1";

if ($stmt = $conexao->prepare($sql)) {
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $notificacao = $result->fetch_assoc();
    echo json_encode($notificacao ? $notificacao : null);
    $stmt->close();
}
$conexao->close();
?>