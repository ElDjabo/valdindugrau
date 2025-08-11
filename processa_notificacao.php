<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) { exit; }
require_once "../config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = trim($_POST['titulo']);
    $mensagem = trim($_POST['mensagem']);
    $imagem_url = trim($_POST['imagem_url']);
    $link_url = trim($_POST['link_url']); // Captura o link
    
    if(empty($imagem_url)) { $imagem_url = null; }
    if(empty($link_url)) { $link_url = null; }

    $sql = "INSERT INTO notificacoes (titulo, mensagem, imagem_url, link_url) VALUES (?, ?, ?, ?)";
    if ($stmt = $conexao->prepare($sql)) {
        $stmt->bind_param("ssss", $titulo, $mensagem, $imagem_url, $link_url);
        $stmt->execute();
    }
}
header("location: gerenciar_notificacoes.php");
exit;
?>