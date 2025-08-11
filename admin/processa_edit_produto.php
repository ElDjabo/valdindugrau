<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) { exit; }
require_once "../config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $nome = trim($_POST['nome']);
    $descricao = trim($_POST['descricao']);
    $preco = filter_input(INPUT_POST, 'preco', FILTER_VALIDATE_INT);
    $estoque = filter_input(INPUT_POST, 'estoque', FILTER_VALIDATE_INT, ['options' => ['default' => null]]);
    if ($estoque === false || $estoque === '') { $estoque = null; }
    
    $imagem_antiga = trim($_POST['imagem_antiga']);
    $conteudo_tipo = trim($_POST['conteudo_tipo']);
    $conteudo_valor = trim($_POST['conteudo_valor']);
    
    $imagem_path = $imagem_antiga;

    // Lógica de upload de imagem (se uma nova for enviada)
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0) {
        $upload_dir = '../uploads/products/';
        if (!empty($imagem_antiga) && file_exists('../' . $imagem_antiga)) {
            unlink('../' . $imagem_antiga);
        }
        $file_extension = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
        $unique_filename = uniqid('prod_', true) . '.' . $file_extension;
        $target_file = $upload_dir . $unique_filename;
        if (move_uploaded_file($_FILES['imagem']['tmp_name'], $target_file)) {
            $imagem_path = 'uploads/products/' . $unique_filename;
        }
    }
    
    if(empty($conteudo_tipo)) { $conteudo_tipo = null; }
    if(empty($conteudo_valor)) { $conteudo_valor = null; }

    $sql = "UPDATE loja_produtos SET nome = ?, descricao = ?, preco = ?, estoque = ?, imagem_url = ?, conteudo_tipo = ?, conteudo_valor = ? WHERE id = ?";
    if ($stmt = $conexao->prepare($sql)) {
        $stmt->bind_param("ssiisssi", $nome, $descricao, $preco, $estoque, $imagem_path, $conteudo_tipo, $conteudo_valor, $id);
        
        if ($stmt->execute()) {
            // --- NOVO: Registar a ação no log ---
            $admin_id = $_SESSION['admin_id'];
            $admin_username = $_SESSION['admin_username'];
            $acao = "EDITOU_PRODUTO";
            $detalhes = "$admin_username editou o produto '$nome' (ID: $id).";
            
            $log_stmt = $conexao->prepare("INSERT INTO admin_logs (admin_id, admin_username, acao, detalhes) VALUES (?, ?, ?, ?)");
            $log_stmt->bind_param("isss", $admin_id, $admin_username, $acao, $detalhes);
            $log_stmt->execute();
            $log_stmt->close();
            // --- FIM DO REGISTO ---
        }
        $stmt->close();
    }
}
header("location: gerenciar_loja.php");
exit;
?>