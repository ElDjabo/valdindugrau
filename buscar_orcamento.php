<?php
session_start();
require_once "config.php";

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    http_response_code(401);
    exit;
}

header('Content-Type: application/json');
$usuario_id = $_SESSION["id"];
$mes_atual = date('n');
$ano_atual = date('Y');

// SQL CORRIGIDO: Usa uma subconsulta para garantir a precisão do cálculo
$sql = "SELECT 
            o.id,
            o.categoria_id,
            o.valor_limite, 
            c.nome AS categoria_nome,
            COALESCE((
                SELECT SUM(ABS(t.valor)) 
                FROM transacoes t 
                WHERE t.categoria_id = o.categoria_id 
                  AND t.usuario_id = o.usuario_id
                  AND MONTH(t.data) = o.mes 
                  AND YEAR(t.data) = o.ano
                  AND t.valor < 0
            ), 0) AS total_gasto
        FROM 
            orcamentos o
        JOIN 
            categorias c ON o.categoria_id = c.id
        WHERE 
            o.usuario_id = ? AND o.mes = ? AND o.ano = ?
        ORDER BY
            c.nome ASC";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("iii", $usuario_id, $mes_atual, $ano_atual);
$stmt->execute();
$result = $stmt->get_result();
$orcamentos = [];

while ($row = $result->fetch_assoc()) {
    $orcamentos[] = $row;
}

echo json_encode($orcamentos);
$stmt->close();
$conexao->close();
?>