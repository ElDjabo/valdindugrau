<?php
session_start();
require_once "config.php";

header('Content-Type: application/json');

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    http_response_code(401);
    echo json_encode(["error" => "Não autorizado."]);
    exit;
}

$usuario_id = $_SESSION["id"];
$categorias = ['receita' => [], 'despesa' => []];

$sql = "SELECT id, nome, tipo FROM categorias WHERE usuario_id IS NULL OR usuario_id = ?";

if ($stmt = $conexao->prepare($sql)) {
    $stmt->bind_param("i", $usuario_id);
    
    if($stmt->execute()) {
        $resultado = $stmt->get_result();
        while ($linha = $resultado->fetch_assoc()) {
            // Adiciona a categoria ao array correspondente ('receita' ou 'despesa')
            $categorias[$linha['tipo']][] = [
                'id' => $linha['id'],
                'nome' => $linha['nome']
            ];
        }
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Erro ao executar a busca por categorias."]);
        exit;
    }
    $stmt->close();
} else {
    http_response_code(500);
    echo json_encode(["error" => "Erro no servidor ao preparar a busca por categorias."]);
    exit;
}

echo json_encode($categorias);
$conexao->close();
?>