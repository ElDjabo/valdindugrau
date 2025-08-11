<?php
session_start();
require_once "config.php";
header('Content-Type: application/json');

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    http_response_code(401);
    echo json_encode(['error' => 'Não autorizado']);
    exit;
}

$usuario_id = $_SESSION["id"];
$bonus_amount = 1; // O bónus é de 1 Hero Coin
$today = date('Y-m-d');

// --- VERIFICA A ELEGIBILIDADE (quando o método é GET) ---
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt_check = $conexao->prepare("SELECT ultimo_bonus_login FROM usuarios WHERE id = ?");
    $stmt_check->bind_param("i", $usuario_id);
    $stmt_check->execute();
    $result = $stmt_check->get_result();
    $user = $result->fetch_assoc();
    $stmt_check->close();

    $elegivel = ($user && ($user['ultimo_bonus_login'] === null || $user['ultimo_bonus_login'] < $today));
    
    echo json_encode(['eligible' => $elegivel]);
    exit;
}

// --- RESGATA O BÓNUS (quando o método é POST) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt_check = $conexao->prepare("SELECT ultimo_bonus_login FROM usuarios WHERE id = ?");
    $stmt_check->bind_param("i", $usuario_id);
    $stmt_check->execute();
    $result = $stmt_check->get_result();
    $user = $result->fetch_assoc();
    $stmt_check->close();

    if ($user && ($user['ultimo_bonus_login'] === null || $user['ultimo_bonus_login'] < $today)) {
        // Utilizador é elegível, concede o bónus
        $stmt_update = $conexao->prepare("UPDATE usuarios SET creditos = creditos + ?, ultimo_bonus_login = ? WHERE id = ?");
        $stmt_update->bind_param("isi", $bonus_amount, $today, $usuario_id);
        
        if ($stmt_update->execute()) {
            echo json_encode([
                'success' => true,
                'message' => "Você resgatou {$bonus_amount} Hero Coin!"
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erro ao resgatar o bónus.']);
        }
        $stmt_update->close();
    } else {
        // Utilizador não é elegível (já resgatou hoje)
        echo json_encode(['success' => false, 'message' => 'Bónus diário já resgatado hoje.']);
    }
    exit;
}

$conexao->close();
?>