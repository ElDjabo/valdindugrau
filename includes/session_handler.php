<?php
// includes/session_handler.php

// Se a sessão ainda não foi iniciada, configura-a para ser partilhada
// entre herometodos.com.br e todos os seus subdomínios.
if (session_status() === PHP_SESSION_NONE) {
    // O '.' antes do domínio é o que faz a magia acontecer.
    ini_set('session.cookie_domain', '.herometodos.com.br');
    session_start();
}

// Verifica se o utilizador está logado. Se não estiver, redireciona para a página de login.
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    // Guarda na memória a página que o utilizador estava a tentar aceder
    $_SESSION['redirect_url'] = "https://".$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];
    
    // Redireciona para a página de login do site principal
    header("location: https://herometodos.com.br/index.php");
    exit;
}

// Lógica de sessão única para "derrubar" logins antigos
// Inclui a conexão com a base de dados
require_once "config.php"; 

$user_id_check = $_SESSION['id'];
$current_session_id = session_id();

$stmt_session = $conexao->prepare("SELECT session_id FROM usuarios WHERE id = ?");
$stmt_session->bind_param("i", $user_id_check);
$stmt_session->execute();
$result = $stmt_session->get_result()->fetch_assoc();
$stmt_session->close();

// Se o ID da sessão guardado for diferente do atual, destrói a sessão antiga.
if ($result && $result['session_id'] !== null && $result['session_id'] !== $current_session_id) {
    session_destroy();
    header("location: https://herometodos.com.br/index.php?error=Sessão terminada por novo login.");
    exit;
}
?>