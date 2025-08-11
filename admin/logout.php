<?php
// Usa o nome de sessão específico do admin
session_name('admin_session');
session_start();

// Limpa todas as variáveis de sessão
$_SESSION = array();

// Destrói a sessão
session_destroy();

// Redireciona para a página de login do admin
header("location: index.php");
exit;
?>