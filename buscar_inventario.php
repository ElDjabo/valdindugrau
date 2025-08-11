<?php
session_start();
require_once "config.php";
header('Content-Type: application/json');
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) { exit; }
$usuario_id = $_SESSION['id'];

$inventario = [];
// Query atualizada para buscar também o ID do item no inventário (i.id)
$sql = "SELECT 
            i.id as inventario_id,
            p.nome, p.descricao, p.imagem_url, p.conteudo_tipo, p.conteudo_valor, i.data_compra 
        FROM user_inventario i
        JOIN loja_produtos p ON i.produto_id = p.id
        WHERE i.usuario_id = ?
        ORDER BY i.data_compra DESC";

if ($stmt = $conexao->prepare($sql)) {
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while($row = $result->fetch_assoc()){
        $inventario[] = $row;
    }
    $stmt->close();
}
echo json_encode($inventario);
$conexao->close();
?>