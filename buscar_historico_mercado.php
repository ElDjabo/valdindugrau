<?php
session_start();
require_once "config.php";
header('Content-Type: application/json');

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    echo json_encode(['success' => false, 'historico' => [], 'pagination' => null]);
    exit;
}

// Lógica de Paginação
$registos_por_pagina = 5; // Define o número de vendas por página
$pagina_atual = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT, ['options' => ['default' => 1, 'min_range' => 1]]);
$offset = ($pagina_atual - 1) * $registos_por_pagina;

// 1. Contar o total de registos no histórico
$total_registos_query = $conexao->query("SELECT COUNT(id) as total FROM mercado_historico");
$total_registos = $total_registos_query->fetch_assoc()['total'];
$total_paginas = ceil($total_registos / $registos_por_pagina);

// 2. Buscar os registos da página atual
$sql = "SELECT 
            h.preco,
            p.nome as nome_produto,
            p.imagem_url,
            c.id as comprador_id,
            c.nome as comprador_nome,
            v.id as vendedor_id,
            v.nome as vendedor_nome
        FROM mercado_historico h
        JOIN loja_produtos p ON h.produto_id = p.id
        JOIN usuarios c ON h.comprador_id = c.id
        JOIN usuarios v ON h.vendedor_id = v.id
        ORDER BY h.data_venda DESC
        LIMIT ? OFFSET ?";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("ii", $registos_por_pagina, $offset);
$stmt->execute();
$result = $stmt->get_result();
$historico = $result->fetch_all(MYSQLI_ASSOC);

// 3. Montar a resposta JSON com os dados e a informação da paginação
$response = [
    'success' => true, 
    'historico' => $historico,
    'pagination' => [
        'currentPage' => $pagina_atual,
        'totalPages' => $total_paginas
    ]
];

echo json_encode($response);
$conexao->close();
?>