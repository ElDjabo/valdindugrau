<?php
session_start();
require_once "config.php";
header('Content-Type: application/json');
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) { exit; }

$response = [
    'items' => [],
    'badges' => []
];

// Busca itens normais, incluindo o estoque
$sql_items = "SELECT id, nome, descricao, preco, estoque, imagem_url, conteudo_tipo, conteudo_valor FROM loja_produtos WHERE ativo = 1 ORDER BY id DESC";
$result_items = $conexao->query($sql_items);
while ($row = $result_items->fetch_assoc()) {
    $response['items'][] = $row;
}

// Busca emblemas
$sql_badges = "SELECT id, nome, descricao, icone_classe, imagem_url, preco FROM profile_badges WHERE ativo = 1 ORDER BY preco ASC";
$result_badges = $conexao->query($sql_badges);
while ($row = $result_badges->fetch_assoc()) {
    $response['badges'][] = $row;
}

echo json_encode($response);
$conexao->close();
?>