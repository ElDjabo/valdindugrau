<?php
session_start();
require_once "config.php";

header('Content-Type: application/json');

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    http_response_code(401); 
    echo json_encode(["error" => "Não autorizado."]); 
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'] ?? null;
$descricao = $data['description'] ?? '';
$valor = $data['amount'] ?? null;
$data_transacao = $data['date'] ?? '';
$usuario_id = $_SESSION["id"];

if (empty($id) || empty($descricao) || !is_numeric($valor) || empty($data_transacao)) {
    http_response_code(400); 
    echo json_encode(["error" => "Todos os campos são obrigatórios."]); 
    exit;
}

$sql = "UPDATE transacoes SET descricao = ?, valor = ?, data = ? WHERE id = ? AND usuario_id = ?";

if ($stmt = $conexao->prepare($sql)) {
    $stmt->bind_param("sdsii", $descricao, $valor, $data_transacao, $id, $usuario_id);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode(["success" => true]);
        } else {
            echo json_encode(["success" => false, "message" => "Nenhuma alteração foi feita."]);
        }
    } else {
        http_response_code(500); 
        echo json_encode(["error" => "Erro ao executar a atualização: " . $stmt->error]);
    }
    $stmt->close();
} else {
    http_response_code(500);
    echo json_encode(["error" => "Erro ao preparar a consulta: " . $conexao->error]);
}

$conexao->close();
?>