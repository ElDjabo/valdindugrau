<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) { exit; }
require_once "../config.php";

// Ação de Salvar (Criar ou Editar)
if (isset($_POST['save_metodo'])) {
    $metodo_id = filter_input(INPUT_POST, 'metodo_id', FILTER_VALIDATE_INT);
    $titulo = trim($_POST['titulo']);
    $resumo = trim($_POST['resumo']);
    $conteudo = $_POST['conteudo']; // Permitir HTML
    $plan_id = filter_input(INPUT_POST, 'plan_id_necessario', FILTER_VALIDATE_INT);

    if ($titulo && $resumo && $conteudo && $plan_id) {
        if ($metodo_id) { // Editar
            $stmt = $conexao->prepare("UPDATE metodos SET titulo=?, resumo=?, conteudo=?, plan_id_necessario=? WHERE id=?");
            $stmt->bind_param("sssii", $titulo, $resumo, $conteudo, $plan_id, $metodo_id);
        } else { // Criar
            $stmt = $conexao->prepare("INSERT INTO metodos (titulo, resumo, conteudo, plan_id_necessario) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("sssi", $titulo, $resumo, $conteudo, $plan_id);
        }
        $stmt->execute();
    }
}

// Ação de Apagar
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $metodo_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if ($metodo_id) {
        $stmt = $conexao->prepare("DELETE FROM metodos WHERE id = ?");
        $stmt->bind_param("i", $metodo_id);
        $stmt->execute();
    }
}

header("location: gerenciar_metodos.php");
exit;
?>