<?php
// includes/session_check.php

// Inicia a sessão de forma segura
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Se não houver uma sessão de login, redireciona para a página de login.
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: index.php");
    exit;
}

// --- VERIFICAÇÃO DE SESSÃO ÚNICA ---
// Apenas executa a verificação se a conexão com a base de dados ainda não foi estabelecida.
if (!isset($conexao) || !$conexao) {
    require_once "config.php";
}

$user_id_check = $_SESSION['id'];
$current_session_id = session_id();

$stmt_session = $conexao->prepare("SELECT session_id FROM usuarios WHERE id = ?");
$stmt_session->bind_param("i", $user_id_check);
$stmt_session->execute();
$result = $stmt_session->get_result()->fetch_assoc();
$stmt_session->close();

// Se o ID da sessão guardado na base de dados for diferente do ID da sessão atual,
// significa que um novo login foi feito. Destrói a sessão atual e redireciona.
if ($result && $result['session_id'] !== null && $result['session_id'] !== $current_session_id) {
    // Limpa todas as variáveis da sessão
    $_SESSION = array();
    // Destrói a sessão
    session_destroy();
    // Redireciona para o login com uma mensagem clara
    header("location: index.php?error=A sua sessão foi terminada porque a sua conta foi acedida a partir de um novo local.");
    exit;
}
?>