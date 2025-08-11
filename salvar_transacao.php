<?php
session_start();
require_once "config.php";
// Inclui o nosso motor de XP
require_once "includes/xp_system.php";

header('Content-Type: application/json');

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    http_response_code(401); 
    echo json_encode(["error" => "Não autenticado."]); 
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$descricao = $data['description'] ?? '';
$valor = $data['amount'] ?? null;
$data_transacao = $data['date'] ?? '';
$usuario_id = $_SESSION["id"];

if (empty($descricao) || !is_numeric($valor) || empty($data_transacao)) {
    http_response_code(400); 
    echo json_encode(["error" => "Todos os campos são obrigatórios."]); 
    exit;
}

$sql = "INSERT INTO transacoes (descricao, valor, data, usuario_id) VALUES (?, ?, ?, ?)";

if ($stmt = $conexao->prepare($sql)) {
    $stmt->bind_param("sdsi", $descricao, $valor, $data_transacao, $usuario_id);
    
    if ($stmt->execute()) {
        $new_transaction_id = $conexao->insert_id;

        // Concede 5 XP pela nova transação
        awardXp($usuario_id, 5, $conexao);

        echo json_encode(["success" => true, "id" => $new_transaction_id]);
    } else {
        http_response_code(500); 
        echo json_encode(["error" => "Erro ao salvar: " . $stmt->error]);
    }
    $stmt->close();
} else {
    http_response_code(500);
    echo json_encode(["error" => "Erro ao preparar a consulta: " . $conexao->error]);
}

$conexao->close();
?>