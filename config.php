<?php
// Ativa a exibição de erros para depuração
ini_set('display_errors', 1);
error_reporting(E_ALL);

// --- CORREÇÃO DE FUSO HORÁRIO ---
// Define o fuso horário padrão para todos os scripts PHP
date_default_timezone_set('America/Sao_Paulo');

// Configurações do Banco de Dados
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'pedexcfj_HERO2');
define('DB_PASSWORD', 'e2YXgq38KUumZAV7aBTA');
define('DB_NAME', 'pedexcfj_HERO2');

// --- CREDENCIAIS DE API ---
// Adicione os seus tokens aqui para centralizar a segurança
define('TELEGRAM_BOT_TOKEN', '8323047590:AAHwAXjDpglVzbY3S4mMl9zij8L4Bx4Vu7E');
define('MERCADO_PAGO_ACCESS_TOKEN', 'APP_USR-5396033509856931-082117-f10ae829a117bc56c8d288ef55de233b-629351454');


// --- CONEXÃO COM A BASE DE DADOS ---

// Tenta realizar a conexão
$conexao = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Verifica a conexão
if($conexao->connect_error){
    die("FALHA NA CONEXÃO: " . $conexao->connect_error);
}

// Garante que a conexão use o charset correto
$conexao->set_charset("utf8mb4");

// Alinha o fuso horário da sessão da base de dados com o do PHP
$conexao->query("SET time_zone = '-03:00'");

?>