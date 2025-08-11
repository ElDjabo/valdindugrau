<?php
session_start();
require_once "config.php"; 
header('Content-Type: application/json');

// --- FUNÇÃO PARA ENVIAR MENSAGEM ---
function sendTelegramMessage($chat_id, $text) {
    $bot_token = TELEGRAM_BOT_TOKEN;
    $api_url = "https://api.telegram.org/bot" . $bot_token . "/";
    $params = ['chat_id' => $chat_id, 'text' => $text, 'parse_mode' => 'Markdown', 'disable_web_page_preview' => true];
    @file_get_contents($api_url . "sendMessage?" . http_build_query($params));
}

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    echo json_encode(['success' => false, 'message' => 'Utilizador não autenticado.']);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$inventario_id = $data['inventario_id'] ?? null;
$preco = $data['preco'] ?? null;
$usuario_id = $_SESSION['id'];

if (!$inventario_id || !$preco || !is_numeric($preco) || $preco <= 0) {
    echo json_encode(['success' => false, 'message' => 'Dados inválidos.']);
    exit;
}

$conexao->begin_transaction();

try {
    $stmt_check = $conexao->prepare("SELECT produto_id FROM user_inventario WHERE id = ? AND usuario_id = ?");
    $stmt_check->bind_param("ii", $inventario_id, $usuario_id);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();
    
    if ($result_check->num_rows === 0) {
        throw new Exception("Você não possui este item ou ele não existe.");
    }
    $item = $result_check->fetch_assoc();
    $produto_id = $item['produto_id'];
    $stmt_check->close();

    $stmt_insert = $conexao->prepare("INSERT INTO mercado_anuncios (vendedor_id, inventario_id, produto_id, preco) VALUES (?, ?, ?, ?)");
    $stmt_insert->bind_param("iiii", $usuario_id, $inventario_id, $produto_id, $preco);
    $stmt_insert->execute();
    $stmt_insert->close();

    $stmt_delete = $conexao->prepare("DELETE FROM user_inventario WHERE id = ?");
    $stmt_delete->bind_param("i", $inventario_id);
    $stmt_delete->execute();
    $stmt_delete->close();
    
    $conexao->commit();

    // ### INÍCIO DA LÓGICA DE ALERTA ###
    $stmt_produto = $conexao->prepare("SELECT nome FROM loja_produtos WHERE id = ?");
    $stmt_produto->bind_param("i", $produto_id);
    $stmt_produto->execute();
    $produto = $stmt_produto->get_result()->fetch_assoc();
    $stmt_produto->close();

    if ($produto) {
        $link_mercado = "https://herometodos.com.br/mercado.php";
        $alert_message = "📢 *Novo item no mercado!*\n\n";
        $alert_message .= "O item *" . htmlspecialchars($produto['nome']) . "* foi listado por *" . $preco . " Hero Coins*.\n\n";
        $alert_message .= "[Ver no Mercado](".$link_mercado.")";

        $stmt_users = $conexao->prepare("SELECT telegram_id FROM usuarios WHERE telegram_id IS NOT NULL AND telegram_alertas_mercado = 1 AND id != ?");
        $stmt_users->bind_param("i", $usuario_id);
        $stmt_users->execute();
        $result_users = $stmt_users->get_result();

        if ($result_users->num_rows > 0) {
            while ($row = $result_users->fetch_assoc()) {
                sendTelegramMessage($row['telegram_id'], $alert_message);
                usleep(100000); // Atraso de 0.1s para não sobrecarregar
            }
        }
        $stmt_users->close();
    }
    // ### FIM DA LÓGICA DE ALERTA ###

    echo json_encode(['success' => true, 'message' => 'Item listado no mercado com sucesso!']);

} catch (Exception $e) {
    $conexao->rollback();
    if ($conexao->errno == 1062) {
         echo json_encode(['success' => false, 'message' => 'Este item já está listado no mercado.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Ocorreu um erro ao listar o item.']);
    }
}

$conexao->close();
?>