<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) { exit; }
require_once "../config.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id) {
    $sql = "DELETE FROM notificacoes WHERE id = ?";
    if ($stmt = $conexao->prepare($sql)) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
}
header("location: gerenciar_notificacoes.php");
exit;
?>