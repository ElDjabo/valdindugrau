<?php
session_start();
require_once "config.php";
header('Content-Type: application/json');
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) { exit; }

$data = json_decode(file_get_contents("php://input"), true);
$badge_id = $data['badge_id'] ?? null; // Pode ser null para desequipar
$usuario_id = $_SESSION['id'];

if ($badge_id !== null && !is_numeric($badge_id)) {
    echo json_encode(['success' => false, 'message' => 'ID inválido.']);
    exit;
}

// Se for para equipar, verifica se o utilizador possui o emblema
if ($badge_id !== null) {
    $stmt_check = $conexao->prepare("SELECT id FROM user_badges_inventory WHERE usuario_id = ? AND badge_id = ?");
    $stmt_check->bind_param("ii", $usuario_id, $badge_id);
    $stmt_check->execute();
    if ($stmt_check->get_result()->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Você não possui este emblema.']);
        exit;
    }
}

// Atualiza o emblema equipado na tabela de utilizadores
$sql = "UPDATE usuarios SET equipped_badge_id = ? WHERE id = ?";
if ($stmt = $conexao->prepare($sql)) {
    $stmt->bind_param("ii", $badge_id, $usuario_id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erro ao equipar o emblema.']);
    }
}
$conexao->close();
?>