<?php
session_start();
require_once "config.php";

// Apenas atualiza a atividade se o utilizador estiver logado
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    $usuario_id = $_SESSION["id"];
    // Uma simples query de UPDATE é suficiente para acionar a atualização automática do timestamp
    // que definimos no Passo 1. Vamos atualizar o nome para o mesmo nome para acionar.
    $stmt = $conexao->prepare("UPDATE usuarios SET nome = ? WHERE id = ?");
    $stmt->bind_param("si", $_SESSION["nome"], $usuario_id);
    $stmt->execute();
    $stmt->close();
}
$conexao->close();

// Responde com um status de sucesso (sem conteúdo necessário)
http_response_code(204);
?>