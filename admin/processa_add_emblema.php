<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) { exit; }
require_once "../config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST['nome']);
    $descricao = trim($_POST['descricao']);
    $preco = filter_input(INPUT_POST, 'preco', FILTER_VALIDATE_INT);
    $icone_classe = trim($_POST['icone_classe']) ?: null;
    $imagem_path = null;

    // Lógica de Upload da Imagem
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0) {
        $upload_dir = '../uploads/badges/';
        if (!is_dir($upload_dir)) { mkdir($upload_dir, 0755, true); }
        
        $file_extension = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
        $unique_filename = uniqid('badge_', true) . '.' . $file_extension;
        $target_file = $upload_dir . $unique_filename;

        if (move_uploaded_file($_FILES['imagem']['tmp_name'], $target_file)) {
            $imagem_path = 'uploads/badges/' . $unique_filename;
        } else {
            die("Erro: Falha ao mover o ficheiro de imagem. Verifique as permissões da pasta 'uploads/badges'.");
        }
    }

    $sql = "INSERT INTO profile_badges (nome, descricao, preco, icone_classe, imagem_url) VALUES (?, ?, ?, ?, ?)";
    if ($stmt = $conexao->prepare($sql)) {
        $stmt->bind_param("ssiss", $nome, $descricao, $preco, $icone_classe, $imagem_path);
        $stmt->execute();
    }
}
header("location: gerenciar_emblemas.php");
exit;
?>