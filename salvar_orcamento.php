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
$categoria_id = $data['categoria_id'] ?? null;
$valor_limite = $data['valor_limite'] ?? null;
$mes_atual = date('n');
$ano_atual = date('Y');

if (!$categoria_id || !is_numeric($valor_limite) || $valor_limite < 0) {
    echo json_encode(['success' => false, 'message' => 'Dados inválidos.']);
    exit;
}

// Se um ID foi enviado, estamos a EDITAR
if (!empty($orcamento_id)) {
    $sql = "UPDATE orcamentos SET valor_limite = ? WHERE id = ? AND usuario_id = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("dii", $valor_limite, $orcamento_id, $usuario_id);
} else {
    // Senão, verificamos se já existe um para CRIAR ou ATUALIZAR
    $sql_check = "SELECT id FROM orcamentos WHERE usuario_id = ? AND categoria_id = ? AND mes = ? AND ano = ?";
    $stmt_check = $conexao->prepare($sql_check);
    $stmt_check->bind_param("iiii", $usuario_id, $categoria_id, $mes_atual, $ano_atual);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows > 0) {
        $orcamento = $result_check->fetch_assoc();
        $sql = "UPDATE orcamentos SET valor_limite = ? WHERE id = ?";
        $stmt = $conexao->prepare($sql);
        $stmt->bind_param("di", $valor_limite, $orcamento['id']);
    } else {
        $sql = "INSERT INTO orcamentos (usuario_id, categoria_id, valor_limite, mes, ano) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conexao->prepare($sql);
        $stmt->bind_param("iidii", $usuario_id, $categoria_id, $valor_limite, $mes_atual, $ano_atual);
    }
}

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Erro ao salvar no banco de dados.']);
}

$stmt->close();
$conexao->close();
?>