<?php
session_start();
require_once "config.php";
header('Content-Type: application/json');

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    echo json_encode(['success' => false, 'message' => 'Utilizador não autenticado.']);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$produto_id = $data['produto_id'] ?? null;
$usuario_id = $_SESSION['id'];

if (!$produto_id) {
    echo json_encode(['success' => false, 'message' => 'ID do produto não fornecido.']);
    exit;
}

$conexao->begin_transaction();

try {
    // ... (verificação se já possui o item) ...

    // Obter o preço do produto e o saldo do utilizador
    $stmt_info = $conexao->prepare("SELECT preco, estoque FROM loja_produtos WHERE id = ? FOR UPDATE");
    $stmt_info->bind_param("i", $produto_id);
    $stmt_info->execute();
    $produto = $stmt_info->get_result()->fetch_assoc();
    
    $stmt_saldo = $conexao->prepare("SELECT creditos FROM usuarios WHERE id = ? FOR UPDATE");
    $stmt_saldo->bind_param("i", $usuario_id);
    $stmt_saldo->execute();
    $utilizador = $stmt_saldo->get_result()->fetch_assoc();

    // --- CORREÇÃO APLICADA AQUI ---
    // Força os valores a serem tratados como números
    $preco_produto = (int)($produto['preco'] ?? 0);
    $estoque_produto = $produto['estoque'];
    $saldo_utilizador = (int)($utilizador['creditos'] ?? 0);

    if ($preco_produto <= 0) {
        throw new Exception("Produto não encontrado ou com preço inválido.");
    }

    if ($estoque_produto !== null && $estoque_produto <= 0) {
        throw new Exception("Este item está esgotado!");
    }

    if ($saldo_utilizador < $preco_produto) {
        throw new Exception("Hero Coins insuficientes.");
    }
    
    // O resto da lógica continua igual
    $novo_saldo = $saldo_utilizador - $preco_produto;
    $stmt_update = $conexao->prepare("UPDATE usuarios SET creditos = ? WHERE id = ?");
    $stmt_update->bind_param("ii", $novo_saldo, $usuario_id);
    $stmt_update->execute();

    if ($estoque_produto !== null) {
        $stmt_estoque = $conexao->prepare("UPDATE loja_produtos SET estoque = estoque - 1 WHERE id = ?");
        $stmt_estoque->bind_param("i", $produto_id);
        $stmt_estoque->execute();
        $stmt_estoque->close();
    }

    $stmt_insert = $conexao->prepare("INSERT INTO user_inventario (usuario_id, produto_id, data_compra) VALUES (?, ?, NOW())");
    $stmt_insert->bind_param("ii", $usuario_id, $produto_id);
    $stmt_insert->execute();

    $conexao->commit();
    echo json_encode(['success' => true, 'message' => 'Compra realizada com sucesso!', 'new_balance' => $novo_saldo]);

} catch (Exception $e) {
    $conexao->rollback();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$conexao->close();
?>