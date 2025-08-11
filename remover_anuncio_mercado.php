<?php
session_start();
require_once "config.php";
header('Content-Type: application/json');

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    echo json_encode(['success' => false, 'message' => 'Utilizador não autenticado.']);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$anuncio_id = $data['anuncio_id'] ?? null;
$usuario_id = $_SESSION['id'];

if (!$anuncio_id || !is_numeric($anuncio_id)) {
    echo json_encode(['success' => false, 'message' => 'ID do anúncio inválido.']);
    exit;
}

$conexao->begin_transaction();

try {
    // 1. Verificar se o anúncio existe e se pertence ao utilizador logado
    $stmt_check = $conexao->prepare("SELECT produto_id, vendedor_id FROM mercado_anuncios WHERE id = ?");
    $stmt_check->bind_param("i", $anuncio_id);
    $stmt_check->execute();
    $anuncio = $stmt_check->get_result()->fetch_assoc();
    $stmt_check->close();

    if (!$anuncio) {
        throw new Exception("Anúncio não encontrado.");
    }
    if ($anuncio['vendedor_id'] != $usuario_id) {
        throw new Exception("Você não tem permissão para remover este anúncio.");
    }

    $produto_id = $anuncio['produto_id'];

    // 2. Devolver o item ao inventário do utilizador
    $stmt_insert = $conexao->prepare("INSERT INTO user_inventario (usuario_id, produto_id) VALUES (?, ?)");
    $stmt_insert->bind_param("ii", $usuario_id, $produto_id);
    $stmt_insert->execute();
    $stmt_insert->close();

    // 3. Remover o anúncio da tabela do mercado
    $stmt_delete = $conexao->prepare("DELETE FROM mercado_anuncios WHERE id = ?");
    $stmt_delete->bind_param("i", $anuncio_id);
    $stmt_delete->execute();
    $stmt_delete->close();

    // Se tudo deu certo, confirma as operações
    $conexao->commit();

    echo json_encode(['success' => true, 'message' => 'O seu anúncio foi removido e o item devolvido ao seu inventário.']);

} catch (Exception $e) {
    // Se algo deu errado, reverte tudo
    $conexao->rollback();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$conexao->close();
?>