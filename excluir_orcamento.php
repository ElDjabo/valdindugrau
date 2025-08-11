<?php
session_start();
require_once "config.php";

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    http_response_code(401);
    exit;
}
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$usuario_id = $_SESSION["id"];
$orcamento_id = $data['orcamento_id'] ?? null;

if (!$orcamento_id || !is_numeric($orcamento_id)) {
    echo json_encode(['success' => false, 'message' => 'ID do orçamento inválido.']);
    exit;
}

// Prepara e executa a exclusão, garantindo que o orçamento pertence ao utilizador logado
$sql = "DELETE FROM orcamentos WHERE id = ? AND usuario_id = ?";
if ($stmt = $conexao->prepare($sql)) {
    $stmt->bind_param("ii", $orcamento_id, $usuario_id);
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Orçamento não encontrado ou não tem permissão para excluir.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Erro ao executar a exclusão.']);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Erro ao preparar a consulta.']);
}
$conexao->close();
?>