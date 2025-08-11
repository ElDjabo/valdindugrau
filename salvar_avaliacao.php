<?php
session_start();
require_once "config.php";
header('Content-Type: application/json');

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) { 
    echo json_encode(['success' => false, 'message' => 'Não autenticado.']);
    exit; 
}

$data = json_decode(file_get_contents("php://input"), true);
$historico_id = filter_var($data['historico_id'] ?? null, FILTER_VALIDATE_INT);
$vendedor_id = filter_var($data['vendedor_id'] ?? null, FILTER_VALIDATE_INT);
$nota = filter_var($data['nota'] ?? null, FILTER_VALIDATE_INT);
$comentario = isset($data['comentario']) ? trim(htmlspecialchars($data['comentario'])) : null;
$avaliador_id = $_SESSION['id'];

if (!$historico_id || !$vendedor_id || !$nota || $nota < 1 || $nota > 5) {
    echo json_encode(['success' => false, 'message' => 'Dados de avaliação inválidos.']);
    exit;
}

if (empty($comentario)) {
    $comentario = null;
}

$conexao->begin_transaction();
try {
    // 1. Inserir a avaliação
    $stmt_insert = $conexao->prepare("INSERT INTO mercado_avaliacoes (historico_id, avaliador_id, avaliado_id, nota, comentario) VALUES (?, ?, ?, ?, ?)");
    $stmt_insert->bind_param("iiiis", $historico_id, $avaliador_id, $vendedor_id, $nota, $comentario);
    $stmt_insert->execute();
    $stmt_insert->close();

    // 2. Atualizar o status no histórico para 'concluido'
    $stmt_update_hist = $conexao->prepare("UPDATE mercado_historico SET status_avaliacao = 'concluido' WHERE id = ? AND comprador_id = ?");
    $stmt_update_hist->bind_param("ii", $historico_id, $avaliador_id);
    $stmt_update_hist->execute();
    $stmt_update_hist->close();

    // 3. Recalcular a média de avaliação do vendedor
    $stmt_recalc = $conexao->prepare("UPDATE usuarios u SET 
                                        u.total_avaliacoes = (SELECT COUNT(id) FROM mercado_avaliacoes WHERE avaliado_id = ?),
                                        u.avaliacao_media = (SELECT AVG(nota) FROM mercado_avaliacoes WHERE avaliado_id = ?)
                                      WHERE u.id = ?");
    $stmt_recalc->bind_param("iii", $vendedor_id, $vendedor_id, $vendedor_id);
    $stmt_recalc->execute();
    $stmt_recalc->close();

    $conexao->commit();
    echo json_encode(['success' => true, 'message' => 'Avaliação enviada com sucesso!']);

} catch (Exception $e) {
    $conexao->rollback();
    echo json_encode(['success' => false, 'message' => 'Ocorreu um erro ao salvar a avaliação.']);
}
$conexao->close();
?>