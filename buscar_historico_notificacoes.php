<?php
session_start();
require_once "config.php";
header('Content-Type: application/json');

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    http_response_code(401);
    exit;
}

$usuario_id = $_SESSION["id"];

// --- LÓGICA DE PAGINAÇÃO ---
$notificacoes_por_pagina = 10;
$pagina_atual = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT, ['options' => ['default' => 1, 'min_range' => 1]]);
$offset = ($pagina_atual - 1) * $notificacoes_por_pagina;

// Contar o total de notificações (excluindo as escondidas)
$stmt_count = $conexao->prepare("
    SELECT COUNT(n.id) as total 
    FROM notificacoes n
    LEFT JOIN user_hidden_notifications uhn ON n.id = uhn.notificacao_id AND uhn.usuario_id = ?
    WHERE uhn.id IS NULL
");
$stmt_count->bind_param("i", $usuario_id);
$stmt_count->execute();
$total_registos = $stmt_count->get_result()->fetch_assoc()['total'];
$total_paginas = ceil($total_registos / $notificacoes_por_pagina);
$stmt_count->close();

// --- BUSCA DAS NOTIFICAÇÕES DA PÁGINA ATUAL (excluindo as escondidas) ---
$notificacoes = [];
$sql = "SELECT 
            n.id, n.titulo, n.mensagem, n.imagem_url, n.link_url, n.data_criacao,
            (SELECT COUNT(unv.id) FROM user_notificacoes_vistas unv WHERE unv.notificacao_id = n.id AND unv.usuario_id = ?) as is_read
        FROM notificacoes n
        LEFT JOIN user_hidden_notifications uhn ON n.id = uhn.notificacao_id AND uhn.usuario_id = ?
        WHERE uhn.id IS NULL
        ORDER BY n.id DESC
        LIMIT ? OFFSET ?";

if ($stmt = $conexao->prepare($sql)) {
    $stmt->bind_param("iiii", $usuario_id, $usuario_id, $notificacoes_por_pagina, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $notificacoes[] = $row;
    }
    $stmt->close();
}

$resposta = [
    'notifications' => $notificacoes,
    'pagination' => [
        'currentPage' => $pagina_atual,
        'totalPages' => $total_paginas
    ]
];

echo json_encode($resposta);
$conexao->close();