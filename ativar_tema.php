<?php
session_start();
require_once "config.php";
header('Content-Type: application/json');

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) { 
    echo json_encode(['success' => false, 'message' => 'Não autenticado.']);
    exit; 
}

$data = json_decode(file_get_contents("php://input"), true);
$theme_id = $data['theme_id'] ?? null;
$usuario_id = $_SESSION['id'];

// Se o theme_id não for nulo, deve ser um número
if ($theme_id !== null && !is_numeric($theme_id)) {
    echo json_encode(['success' => false, 'message' => 'ID de tema inválido.']);
    exit;
}

// A verificação de posse foi removida, pois os temas são gratuitos

// Atualiza o tema ativo na tabela de utilizadores
$sql = "UPDATE usuarios SET active_theme_id = ? WHERE id = ?";
if ($stmt = $conexao->prepare($sql)) {
    // Usamos 'i' para inteiro, mas o PHP trata o null corretamente aqui
    $stmt->bind_param("ii", $theme_id, $usuario_id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erro ao ativar o tema.']);
    }
}
$conexao->close();
?>