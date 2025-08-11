<?php
session_start();
require_once "config.php";

// Apenas utilizadores logados podem exportar
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    http_response_code(401); 
    exit;
}

$usuario_id = $_SESSION["id"];
$params = [$usuario_id];
$param_types = 'i';
$sql_where = '';

// Constrói a cláusula WHERE baseada nos filtros recebidos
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

$sql = "SELECT descricao, valor, data FROM transacoes WHERE usuario_id = ? $sql_where ORDER BY data DESC";

$stmt = $conexao->prepare($sql);
if ($stmt) {
    $stmt->bind_param($param_types, ...$params);
    $stmt->execute();
    $resultado = $stmt->get_result();

    $filename = "hero_transacoes_" . date('Y-m-d') . ".csv";
    
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');

    $output = fopen('php://output', 'w');
    
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

    // ### CORREÇÃO DEFINITIVA APLICADA AQUI ###
    // Escreve o cabeçalho do CSV com todos os parâmetros para evitar o aviso "Deprecated"
    fputcsv($output, ['Descricao', 'Valor', 'Data'], ';');

    // Escreve os dados
    while ($linha = $resultado->fetch_assoc()) {
        $linha['valor'] = number_format($linha['valor'], 2, ',', '.');
        // ### E AQUI TAMBÉM ###
        fputcsv($output, $linha, ';');
    }

    fclose($output);
    $stmt->close();
}
$conexao->close();
exit();
?>