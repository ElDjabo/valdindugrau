<?php
// Busca todos os anúncios ativos para mostrar na página do mercado
session_start();
require_once "config.php";
header('Content-Type: application/json');

$usuario_id = $_SESSION['id'] ?? 0;

$sql = "SELECT 
            a.id as anuncio_id, 
            a.preco,
            a.vendedor_id,
            u.nome as vendedor_nome,
            p.nome as nome_produto,
            p.imagem_url
        FROM mercado_anuncios a
        JOIN usuarios u ON a.vendedor_id = u.id
        JOIN loja_produtos p ON a.produto_id = p.id
        ORDER BY a.data_anuncio DESC";

$result = $conexao->query($sql);
$anuncios = [];
while($row = $result->fetch_assoc()) {
    $row['is_owner'] = ($row['vendedor_id'] == $usuario_id);
    $anuncios[] = $row;
}

echo json_encode(['success' => true, 'anuncios' => $anuncios]);
$conexao->close();
?>