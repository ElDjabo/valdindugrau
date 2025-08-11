<?php
session_start();
require_once "config.php";

header('Content-Type: application/json');

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    http_response_code(401); 
    echo json_encode([]); 
    exit;
}

$usuario_id = $_SESSION["id"];
$registros_por_pagina = 10;
$pagina_atual = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT, ['options' => ['default' => 1, 'min_range' => 1]]);
$offset = ($pagina_atual - 1) * $registros_por_pagina;

// Constrói a cláusula WHERE baseada nos filtros
$sql_where = 'WHERE usuario_id = ?';
$params = [$usuario_id];
$param_types = 'i';

if (!empty($_GET['date'])) {
    $sql_where .= " AND data = ?";
    $params[] = $_GET['date'];
    $param_types .= 's';
} else {
    if (!empty($_GET['year'])) {
        $sql_where .= " AND YEAR(data) = ?";
        $params[] = $_GET['year'];
        $param_types .= 'i';
    }
    if (!empty($_GET['month'])) {
        $sql_where .= " AND MONTH(data) = ?";
        $params[] = $_GET['month'];
        $param_types .= 'i';
    }
}

// **NOVO**: Calcular totais (entradas e saídas) com os filtros aplicados
$sql_totals = "SELECT 
                    SUM(CASE WHEN valor > 0 THEN valor ELSE 0 END) as income,
                    SUM(CASE WHEN valor < 0 THEN valor ELSE 0 END) as expense
                FROM transacoes $sql_where";
$stmt_totals = $conexao->prepare($sql_totals);
$stmt_totals->bind_param($param_types, ...$params);
$stmt_totals->execute();
$totals_result = $stmt_totals->get_result()->fetch_assoc();
$stmt_totals->close();

// 1. Contar o total de registos com os filtros aplicados
$sql_count = "SELECT COUNT(id) as total FROM transacoes $sql_where";
$stmt_count = $conexao->prepare($sql_count);
$stmt_count->bind_param($param_types, ...$params);
$stmt_count->execute();
$total_registros = $stmt_count->get_result()->fetch_assoc()['total'];
$total_paginas = ceil($total_registros / $registros_por_pagina);
$stmt_count->close();

// 2. Buscar os registos da página atual
$transacoes = [];
$sql_fetch = "SELECT id, descricao, valor, data FROM transacoes $sql_where ORDER BY data DESC, id DESC LIMIT ? OFFSET ?";
$params_fetch = $params; // Copia os parâmetros de filtro
$params_fetch[] = $registros_por_pagina;
$params_fetch[] = $offset;
$param_types_fetch = $param_types . 'ii';

$stmt_fetch = $conexao->prepare($sql_fetch);
$stmt_fetch->bind_param($param_types_fetch, ...$params_fetch);
$stmt_fetch->execute();
$resultado = $stmt_fetch->get_result();
    
while ($linha = $resultado->fetch_assoc()) {
    $transacoes[] = [
        'id' => $linha['id'],
        'description' => $linha['descricao'],
        'amount' => (float)$linha['valor'],
        'date_raw' => $linha['data'],
        'date_formatted' => date("d/m/Y", strtotime($linha['data']))
    ];
}
$stmt_fetch->close();

// Monta a resposta JSON com os dados, os totais e a paginação
$resposta = [
    'records' => $transacoes,
    'totals' => [ // **NOVO**
        'income' => (float)($totals_result['income'] ?? 0),
        'expense' => (float)($totals_result['expense'] ?? 0)
    ],
    'pagination' => [
        'currentPage' => $pagina_atual,
        'totalPages' => $total_paginas,
        'totalRecords' => (int)$total_registros
    ]
];

echo json_encode($resposta);
$conexao->close();
?>