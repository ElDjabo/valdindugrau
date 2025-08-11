<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) { exit; }
require_once "../config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST['nome']);
    $descricao = trim($_POST['descricao']);
    $preco = filter_input(INPUT_POST, 'preco', FILTER_VALIDATE_INT);
    $estoque = filter_input(INPUT_POST, 'estoque', FILTER_VALIDATE_INT, ['options' => ['default' => null]]);
    if ($estoque === false || $estoque === '') { $estoque = null; }

    $conteudo_tipo = trim($_POST['conteudo_tipo']);
    $conteudo_valor = trim($_POST['conteudo_valor']);
    $imagem_path = null;

    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0) {
        $upload_dir = '../uploads/products/';
        if (!is_dir($upload_dir)) { mkdir($upload_dir, 0755, true); }
        $file_extension = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
        $unique_filename = uniqid('prod_', true) . '.' . $file_extension;
        $target_file = $upload_dir . $unique_filename;
        if (move_uploaded_file($_FILES['imagem']['tmp_name'], $target_file)) {
            $imagem_path = 'uploads/products/' . $unique_filename;
        } else {
            die("Erro: Falha ao mover o ficheiro de imagem.");
        }
    }
    
    if(empty($conteudo_tipo)) { $conteudo_tipo = null; }
    if(empty($conteudo_valor)) { $conteudo_valor = null; }

    $sql = "INSERT INTO loja_produtos (nome, descricao, preco, estoque, imagem_url, conteudo_tipo, conteudo_valor) VALUES (?, ?, ?, ?, ?, ?, ?)";
    if ($stmt = $conexao->prepare($sql)) {
        $stmt->bind_param("ssiisss", $nome, $descricao, $preco, $estoque, $imagem_path, $conteudo_tipo, $conteudo_valor);
        
        if ($stmt->execute()) {
            // --- NOVO: Registar a ação no log ---
            $admin_id = $_SESSION['admin_id'];
            $admin_username = $_SESSION['admin_username'];
            $acao = "CRIOU_PRODUTO";
            $detalhes = "$admin_username criou o produto '$nome' com o preço de $preco moedas.";
            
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