<?php
session_name('admin_session');
session_start();
require_once "../config.php";
header('Content-Type: application/json');

if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) {
    http_response_code(401);
    echo json_encode(['error' => 'Não autorizado']);
    exit;
}

$response = [];

// 1. Estatísticas Principais
$response['stats']['itens_a_venda'] = $conexao->query("SELECT COUNT(id) as count FROM mercado_anuncios")->fetch_assoc()['count'];
$response['stats']['total_taxas'] = $conexao->query("SELECT SUM(taxa) as sum FROM mercado_historico")->fetch_assoc()['sum'] ?? 0;

$volume_24h = $conexao->query("SELECT SUM(preco) as sum FROM mercado_historico WHERE data_venda >= NOW() - INTERVAL 24 HOUR")->fetch_assoc()['sum'];
$response['stats']['volume_24h'] = $volume_24h ?? 0;

$volume_7d = $conexao->query("SELECT SUM(preco) as sum FROM mercado_historico WHERE data_venda >= NOW() - INTERVAL 7 DAY")->fetch_assoc()['sum'];
$response['stats']['volume_7d'] = $volume_7d ?? 0;

// 2. Itens Mais Populares
$response['populares'] = [];
$sql_populares = "SELECT p.nome, COUNT(h.id) as total_vendas, AVG(h.preco) as preco_medio
                  FROM mercado_historico h
                  JOIN loja_produtos p ON h.produto_id = p.id
                  GROUP BY p.nome
                  ORDER BY total_vendas DESC
                  LIMIT 5";
$result_populares = $conexao->query($sql_populares);
while($row = $result_populares->fetch_assoc()) {
    $response['populares'][] = $row;
}

// 3. Histórico Completo de Vendas com Paginação
$registos_por_pagina = 10;
$pagina_atual = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT, ['options' => ['default' => 1, 'min_range' => 1]]);
$offset = ($pagina_atual - 1) * $registos_por_pagina;

$total_registos = $conexao->query("SELECT COUNT(id) as total FROM mercado_historico")->fetch_assoc()['total'];
$total_paginas = ceil($total_registos / $registos_por_pagina);

$response['historico'] = [
    'vendas' => [],
    'pagination' => [
        'currentPage' => $pagina_atual,
        'totalPages' => $total_paginas
    ]
];
$sql_historico = "SELECT 
                    h.preco, h.data_venda,
                    p.nome as nome_produto,
                    c.nome as comprador_nome,
                    v.nome as vendedor_nome
                  FROM mercado_historico h
                  JOIN loja_produtos p ON h.produto_id = p.id
                  JOIN usuarios c ON h.comprador_id = c.id
                  JOIN usuarios v ON h.vendedor_id = v.id
                  ORDER BY h.data_venda DESC
                  LIMIT ? OFFSET ?";
$stmt_historico = $conexao->prepare($sql_historico);
$stmt_historico->bind_param("ii", $registos_por_pagina, $offset);
$stmt_historico->execute();
$result_historico = $stmt_historico->get_result();
while($row = $result_historico->fetch_assoc()){
    $response['historico']['vendas'][] = $row;
}
$stmt_historico->close();

echo json_encode($response);
$conexao->close();
?>