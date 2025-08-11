<?php
session_start();
require_once "config.php";

// Verifica se o utilizador está logado para proteger o endpoint
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    http_response_code(401);
    echo json_encode(["error" => "Não autorizado"]);
    exit;
}

// Query para somar o valor ABSOLUTO de todas as transações
// ABS(valor) garante que tanto entradas (100) como saídas (-50) somem positivamente (100 + 50 = 150)
$sql = "SELECT SUM(ABS(valor)) as total_movimentado FROM transacoes";

$total_movimentado = 0;
if ($resultado = $conexao->query($sql)) {
    $linha = $resultado->fetch_assoc();
    $total_movimentado = $linha['total_movimentado'] ?? 0;
    $resultado->free();
}

$conexao->close();

header('Content-Type: application/json');
echo json_encode(['total_movimentado' => (float)$total_movimentado]);
?>