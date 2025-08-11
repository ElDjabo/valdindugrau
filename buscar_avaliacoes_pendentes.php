<?php
session_start();
require_once "config.php";
header('Content-Type: application/json');

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) { exit; }
$usuario_id = $_SESSION['id'];

$sql = "SELECT 
            h.id as historico_id,
            p.nome,
            p.imagem_url,
            h.vendedor_id,
            v.nome as vendedor_nome
        FROM mercado_historico h
        JOIN loja_produtos p ON h.produto_id = p.id
        JOIN usuarios v ON h.vendedor_id = v.id
        WHERE h.comprador_id = ? AND h.status_avaliacao = 'pendente'";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$avaliacoes = $result->fetch_all(MYSQLI_ASSOC);

echo json_encode(['success' => true, 'avaliacoes' => $avaliacoes]);
$conexao->close();
?>