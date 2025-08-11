<?php
session_start();
require_once "config.php";

header('Content-Type: application/json');

$response = ["success" => false, "message" => "Erro desconhecido."];

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    $response = ["success" => false, "message" => "Não autorizado. Faça login novamente."];
    echo json_encode($response);
    exit;
}

$usuario_id = $_SESSION["id"];
$custo_caixa = 1; // Custo de cada jogada na caixa em moeda_raspadinha

// Validação da caixa escolhida (enviada via POST)
$data = json_decode(file_get_contents("php://input"), true);
$caixa_escolhida_index = $data['boxIndex'] ?? null; // Índice da caixa escolhida (0-base)

if ($caixa_escolhida_index === null || !is_numeric($caixa_escolhida_index) || $caixa_escolhida_index < 0 || $caixa_escolhida_index > 4) {
    $response = ["success" => false, "message" => "Caixa inválida selecionada."];
    echo json_encode($response);
    exit;
}


// 1. Verificar saldo da moeda especial
$stmt = $conexao->prepare("SELECT moeda_raspadinha FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user || $user['moeda_raspadinha'] < $custo_caixa) {
    $response = ["success" => false, "message" => "Moedas especiais insuficientes! Você precisa de " . $custo_caixa . " moedas."];
    echo json_encode($response);
    exit;
}

// 2. Dedução do custo da jogada
$novo_saldo_moeda_raspadinha = $user['moeda_raspadinha'] - $custo_caixa;
$stmt = $conexao->prepare("UPDATE usuarios SET moeda_raspadinha = ? WHERE id = ?");
$stmt->bind_param("ii", $novo_saldo_moeda_raspadinha, $usuario_id);
$stmt->execute();

// 3. Definir Prémios e Probabilidades para as Caixas com ÍCONES
$premios_possiveis = [
    // Prémios e seus ícones
    ['tipo' => 'moeda_normal', 'valor' => 50, 'label' => '+R$50 (Saldo)', 'icon' => 'fas fa-sack-dollar', 'color' => '#4CAF50'], // Verde
    ['tipo' => 'moeda_raspadinha', 'valor' => 5, 'label' => '+5 Moedas Especiais', 'icon' => 'fas fa-star', 'color' => '#FFD700'], // Dourado
    ['tipo' => 'moeda_normal', 'valor' => 10, 'label' => '+R$10 (Saldo)', 'icon' => 'fas fa-coins', 'color' => '#8A2BE2'], // Roxo
    ['tipo' => 'nada', 'valor' => 0, 'label' => 'Nada', 'icon' => 'fas fa-times-circle', 'color' => '#e92929'], // Vermelho
    ['tipo' => 'nada', 'valor' => 0, 'label' => 'Tente Novamente', 'icon' => 'fas fa-sad-tear', 'color' => '#607D8B'], // Cinza
];

shuffle($premios_possiveis); // Embaralha a ordem dos prémios

// O prémio da caixa escolhida
$premio_final = $premios_possiveis[$caixa_escolhida_index];
$ganhou = ($premio_final['tipo'] !== 'nada');


// 4. Atribuir o prémio (se ganhou)
if ($ganhou) {
    if ($premio_final['tipo'] === 'moeda_normal') {
        $descricao_premio = "Prêmio Caixa: " . $premio_final['valor'] . " R$";
        $stmt_premio = $conexao->prepare("INSERT INTO transacoes (descricao, valor, data, usuario_id) VALUES (?, ?, CURDATE(), ?)");
        $stmt_premio->bind_param("sdi", $descricao_premio, $premio_final['valor'], $usuario_id);
        $stmt_premio->execute();
        $stmt_premio->close();

    } elseif ($premio_final['tipo'] === 'moeda_raspadinha') {
        $stmt_premio = $conexao->prepare("UPDATE usuarios SET moeda_raspadinha = moeda_raspadinha + ? WHERE id = ?");
        $stmt_premio->bind_param("ii", $premio_final['valor'], $usuario_id);
        $stmt_premio->execute();
        $stmt_premio->close();
    }
}

// 5. Registrar a jogada na tabela jogadas_premios
$stmt_log = $conexao->prepare("INSERT INTO jogadas_premios (usuario_id, tipo_jogo, ganhou, premio_valor, premio_tipo) VALUES (?, ?, ?, ?, ?)");
$tipo_jogo = 'caixa';
$stmt_log->bind_param("isiis", $usuario_id, $tipo_jogo, $ganhou, $premio_final['valor'], $premio_final['tipo']);
$stmt_log->execute();
$stmt_log->close();

// 6. Obter o saldo atualizado de moeda_raspadinha para retornar ao frontend
$stmt_saldo_atualizado = $conexao->prepare("SELECT moeda_raspadinha FROM usuarios WHERE id = ?");
$stmt_saldo_atualizado->bind_param("i", $usuario_id);
$stmt_saldo_atualizado->execute();
$result_saldo_atualizado = $stmt_saldo_atualizado->get_result();
$user_saldo_atualizado = $result_saldo_atualizado->fetch_assoc();
$stmt_saldo_atualizado->close();


$response = [
    "success" => true,
    "ganhou" => $ganhou,
    "premio" => $premio_final,
    "caixa_aberta_index" => $caixa_escolhida_index, // Retorna qual caixa foi aberta
    "saldo_moeda_especial_atual" => $user_saldo_atualizado['moeda_raspadinha'] ?? $novo_saldo_moeda_raspadinha,
    "message" => $ganhou ? "Parabéns! Você ganhou: " . $premio_final['label'] . "!" : "Que pena: " . $premio_final['label'] . "."
];

echo json_encode($response);
$conexao->close();
?>