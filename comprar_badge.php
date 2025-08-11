<?php
session_start();
require_once "config.php";
header('Content-Type: application/json');

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    echo json_encode(['success' => false, 'message' => 'Utilizador não autenticado.']);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$badge_id = $data['badge_id'] ?? null;
$usuario_id = $_SESSION['id'];

if (!$badge_id) {
    echo json_encode(['success' => false, 'message' => 'ID do emblema não fornecido.']);
    exit;
}

$conexao->begin_transaction();

try {
    // Busca o preço do emblema e o saldo do utilizador
    $stmt_info = $conexao->prepare("SELECT preco FROM profile_badges WHERE id = ?");
    $stmt_info->bind_param("i", $badge_id);
    $stmt_info->execute();
    $badge = $stmt_info->get_result()->fetch_assoc();
    $preco_badge = $badge['preco'] ?? null;

    $stmt_saldo = $conexao->prepare("SELECT creditos FROM usuarios WHERE id = ? FOR UPDATE");
    $stmt_saldo->bind_param("i", $usuario_id);
    $stmt_saldo->execute();
    $utilizador = $stmt_saldo->get_result()->fetch_assoc();
    $saldo_utilizador = $utilizador['creditos'] ?? 0;
    
    // Verifica se o utilizador já possui o emblema
    $stmt_check = $conexao->prepare("SELECT id FROM user_badges_inventory WHERE usuario_id = ? AND badge_id = ?");
    $stmt_check->bind_param("ii", $usuario_id, $badge_id);
    $stmt_check->execute();
    if ($stmt_check->get_result()->num_rows > 0) {
        throw new Exception("Você já possui este emblema.");
    }

    if ($preco_badge === null) throw new Exception("Emblema não encontrado.");
    if ($saldo_utilizador < $preco_badge) throw new Exception("Hero Coins insuficientes.");
    
    // Deduz o valor e adiciona o emblema ao inventário
    $novo_saldo = $saldo_utilizador - $preco_badge;
    $stmt_update = $conexao->prepare("UPDATE usuarios SET creditos = ? WHERE id = ?");
    $stmt_update->bind_param("ii", $novo_saldo, $usuario_id);
    $stmt_update->execute();

    $stmt_insert = $conexao->prepare("INSERT INTO user_badges_inventory (usuario_id, badge_id) VALUES (?, ?)");
    $stmt_insert->bind_param("ii", $usuario_id, $badge_id);
    $stmt_insert->execute();

    $conexao->commit();
    echo json_encode(['success' => true, 'message' => 'Emblema comprado com sucesso!', 'new_balance' => $novo_saldo]);

} catch (Exception $e) {
    $conexao->rollback();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$conexao->close();
?>