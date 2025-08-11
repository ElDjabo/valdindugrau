<?php
// --- SCRIPT DE TESTE DE COMPRA NO MERCADO ---
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once "config.php";
echo "<pre style='font-family: monospace; background: #222; color: #eee; padding: 20px;'>";
echo "<h1>Teste de Diagnóstico do Mercado</h1>";

// --- CONFIGURE ESTES VALORES PARA O SEU TESTE ---
$id_do_comprador = 13;   // <--- COLOQUE AQUI O ID DO UTILIZADOR QUE VAI COMPRAR
$id_do_anuncio = 16;     // <--- COLOQUE AQUI O ID DO ANÚNCIO QUE ESTÁ NO MERCADO
// ----------------------------------------------------

echo "A testar compra...<br>";
echo "Comprador ID: $id_do_comprador<br>";
echo "Anúncio ID: $id_do_anuncio<br>";
echo "----------------------------------------<br>";

// Desativa o autocommit para controlar a transação
$conexao->autocommit(FALSE);

try {
    echo "[PASSO 1/7] A obter detalhes do anúncio... ";
    $stmt_anuncio = $conexao->prepare("SELECT vendedor_id, produto_id, preco FROM mercado_anuncios WHERE id = ? FOR UPDATE");
    if(!$stmt_anuncio) throw new Exception("Falha ao preparar a consulta do anúncio.");
    $stmt_anuncio->bind_param("i", $id_do_anuncio);
    $stmt_anuncio->execute();
    $anuncio = $stmt_anuncio->get_result()->fetch_assoc();
    $stmt_anuncio->close();

    if (!$anuncio) throw new Exception("FALHA: Anúncio não encontrado na tabela 'mercado_anuncios'. Verifique o ID.");
    echo "OK.<br>";

    $vendedor_id = $anuncio['vendedor_id'];
    $produto_id = $anuncio['produto_id'];
    $preco = (int)$anuncio['preco'];
    echo " > Vendedor: $vendedor_id | Produto: $produto_id | Preço: $preco moedas<br>";

    if ($id_do_comprador == $vendedor_id) throw new Exception("FALHA: O comprador é o próprio vendedor.");

    echo "[PASSO 2/7] A verificar saldo do comprador... ";
    $stmt_comprador = $conexao->prepare("SELECT creditos FROM usuarios WHERE id = ? FOR UPDATE");
    if(!$stmt_comprador) throw new Exception("Falha ao preparar a consulta do comprador.");
    $stmt_comprador->bind_param("i", $id_do_comprador);
    $stmt_comprador->execute();
    $saldo_comprador = (int)$stmt_comprador->get_result()->fetch_assoc()['creditos'];
    $stmt_comprador->close();
    echo "OK (Saldo: $saldo_comprador moedas).<br>";

    if ($saldo_comprador < $preco) throw new Exception("FALHA: Saldo insuficiente.");

    echo "[PASSO 3/7] A deduzir moedas do comprador... ";
    $novo_saldo_comprador = $saldo_comprador - $preco;
    $stmt_update_comprador = $conexao->prepare("UPDATE usuarios SET creditos = ? WHERE id = ?");
    $stmt_update_comprador->bind_param("ii", $novo_saldo_comprador, $id_do_comprador);
    if(!$stmt_update_comprador->execute()) throw new Exception("FALHA ao atualizar saldo do comprador.");
    echo "OK (Novo saldo: $novo_saldo_comprador).<br>";
    $stmt_update_comprador->close();

    echo "[PASSO 4/7] A creditar moedas ao vendedor... ";
    $ganho_vendedor = floor($preco * 0.95); // 5% de taxa
    $stmt_update_vendedor = $conexao->prepare("UPDATE usuarios SET creditos = creditos + ? WHERE id = ?");
    $stmt_update_vendedor->bind_param("ii", $ganho_vendedor, $vendedor_id);
    if(!$stmt_update_vendedor->execute()) throw new Exception("FALHA ao creditar o vendedor.");
    echo "OK (Vendedor recebe: $ganho_vendedor moedas).<br>";
    $stmt_update_vendedor->close();

    echo "[PASSO 5/7] A mover o item para o inventário do comprador... ";
    $stmt_add_item = $conexao->prepare("INSERT INTO user_inventario (usuario_id, produto_id) VALUES (?, ?)");
    $stmt_add_item->bind_param("ii", $id_do_comprador, $produto_id);
    if(!$stmt_add_item->execute()) throw new Exception("FALHA ao adicionar item ao inventário.");
    echo "OK.<br>";
    $stmt_add_item->close();

    echo "[PASSO 6/7] A remover o anúncio do mercado... ";
    $stmt_delete_anuncio = $conexao->prepare("DELETE FROM mercado_anuncios WHERE id = ?");
    $stmt_delete_anuncio->bind_param("i", $id_do_anuncio);
    if(!$stmt_delete_anuncio->execute()) throw new Exception("FALHA ao remover o anúncio.");
    echo "OK.<br>";
    $stmt_delete_anuncio->close();
    
    echo "[PASSO 7/7] A registar no histórico para avaliação... ";
    $taxa_calculada = $preco - $ganho_vendedor;
    $stmt_historico = $conexao->prepare("INSERT INTO mercado_historico (produto_id, vendedor_id, comprador_id, preco, taxa, status_avaliacao) VALUES (?, ?, ?, ?, ?, 'pendente')");
    $stmt_historico->bind_param("iiiii", $produto_id, $vendedor_id, $id_do_comprador, $preco, $taxa_calculada);
    if(!$stmt_historico->execute()) throw new Exception("FALHA ao registar no histórico.");
    echo "OK.<br>";
    $stmt_historico->close();

    // Se tudo correu bem, confirma as alterações
    $conexao->commit();
    echo "----------------------------------------<br>";
    echo "<strong style='color: #49aa26;'>SUCESSO! Transação concluída e guardada no banco de dados.</strong>";

} catch (Exception $e) {
    // Se algo deu errado, reverte todas as alterações
    $conexao->rollback();
    echo "<br><strong style='color: #e92929;'>ERRO: A transação falhou. Nenhuma alteração foi feita no banco de dados.</strong><br>";
    echo " > Mensagem de erro: " . $e->getMessage();
}

$conexao->autocommit(TRUE);
$conexao->close();
echo "</pre>";
?>