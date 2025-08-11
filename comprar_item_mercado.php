<?php
session_start();
require_once "config.php";
header('Content-Type: application/json');

// Resposta padrão
$response = ['success' => false, 'message' => 'Ocorreu um erro desconhecido.'];

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    $response['message'] = 'Você precisa de estar logado para comprar.';
    echo json_encode($response);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$anuncio_id = filter_var($data['anuncio_id'] ?? null, FILTER_VALIDATE_INT);
$comprador_id = $_SESSION['id'];
$taxa_mercado = 0.05; // 5%

if (!$anuncio_id) {
    $response['message'] = 'ID do anúncio inválido.';
    echo json_encode($response);
    exit;
}

// Desativa o autocommit para controlar a transação manualmente
$conexao->autocommit(FALSE);

try {
    // 1. Obter detalhes do anúncio e bloquear a linha
    $stmt_anuncio = $conexao->prepare("SELECT vendedor_id, produto_id, preco FROM mercado_anuncios WHERE id = ? FOR UPDATE");
    if(!$stmt_anuncio) throw new Exception("Erro ao preparar a consulta do anúncio.");
    $stmt_anuncio->bind_param("i", $anuncio_id);
    $stmt_anuncio->execute();
    $anuncio = $stmt_anuncio->get_result()->fetch_assoc();
    $stmt_anuncio->close();

    if (!$anuncio) {
        throw new Exception("Este item não está mais à venda ou já foi comprado.");
    }

    $vendedor_id = $anuncio['vendedor_id'];
    $produto_id = $anuncio['produto_id'];
    $preco = (int)$anuncio['preco'];

    if ($comprador_id == $vendedor_id) {
        throw new Exception("Você не pode comprar o seu próprio item.");
    }

    // 2. Verificar o saldo do comprador
    $stmt_comprador = $conexao->prepare("SELECT creditos FROM usuarios WHERE id = ? FOR UPDATE");
    if(!$stmt_comprador) throw new Exception("Erro ao preparar a consulta do comprador.");
    $stmt_comprador->bind_param("i", $comprador_id);
    $stmt_comprador->execute();
    $saldo_comprador = (int)$stmt_comprador->get_result()->fetch_assoc()['creditos'];
    $stmt_comprador->close();

    if ($saldo_comprador < $preco) {
        throw new Exception("Hero Coins insuficientes para realizar esta compra.");
    }

    // 3. Executar as transferências
    $novo_saldo_comprador = $saldo_comprador - $preco;
    $stmt_update_comprador = $conexao->prepare("UPDATE usuarios SET creditos = ? WHERE id = ?");
    $stmt_update_comprador->bind_param("ii", $novo_saldo_comprador, $comprador_id);
    if(!$stmt_update_comprador->execute()) throw new Exception("Erro ao atualizar o saldo do comprador.");
    $stmt_update_comprador->close();

    $ganho_vendedor = floor($preco * (1 - $taxa_mercado));
    $stmt_update_vendedor = $conexao->prepare("UPDATE usuarios SET creditos = creditos + ? WHERE id = ?");
    $stmt_update_vendedor->bind_param("ii", $ganho_vendedor, $vendedor_id);
    if(!$stmt_update_vendedor->execute()) throw new Exception("Erro ao creditar o vendedor.");
    $stmt_update_vendedor->close();

    // 4. Mover o item
    $stmt_add_item = $conexao->prepare("INSERT INTO user_inventario (usuario_id, produto_id) VALUES (?, ?)");
    $stmt_add_item->bind_param("ii", $comprador_id, $produto_id);
    if(!$stmt_add_item->execute()) throw new Exception("Erro ao adicionar o item ao seu inventário.");
    $stmt_add_item->close();

    // 5. Remover o anúncio
    $stmt_delete_anuncio = $conexao->prepare("DELETE FROM mercado_anuncios WHERE id = ?");
    $stmt_delete_anuncio->bind_param("i", $anuncio_id);
    if(!$stmt_delete_anuncio->execute()) throw new Exception("Erro ao remover o anúncio do mercado.");
    $stmt_delete_anuncio->close();

    // 6. Registar no histórico para avaliação
    $taxa_calculada = $preco - $ganho_vendedor;
    $stmt_historico = $conexao->prepare("INSERT INTO mercado_historico (produto_id, vendedor_id, comprador_id, preco, taxa, status_avaliacao) VALUES (?, ?, ?, ?, ?, 'pendente')");
    $stmt_historico->bind_param("iiiii", $produto_id, $vendedor_id, $comprador_id, $preco, $taxa_calculada);
    if(!$stmt_historico->execute()) throw new Exception("Erro ao registar a transação no histórico.");
    $stmt_historico->close();

    // Se tudo correu bem, confirma as alterações
    $conexao->commit();
    $response = ['success' => true, 'message' => 'Item comprado com sucesso! Verifique o seu inventário.'];

} catch (Exception $e) {
    // Se algo deu errado, reverte todas as alterações
    $conexao->rollback();
    $response['message'] = $e->getMessage();
}

// Reativa o autocommit e fecha a conexão
$conexao->autocommit(TRUE);
$conexao->close();
echo json_encode($response);
?>