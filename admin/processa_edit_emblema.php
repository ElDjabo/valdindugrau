<?php
session_name('admin_session');
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) { exit; }
require_once "../config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $nome = trim($_POST['nome']);
    // ... (outras variáveis do formulário)

    if ($id) {
        // ... (lógica de upload e atualização da imagem)

        $sql = "UPDATE profile_badges SET nome = ?, descricao = ?, preco = ?, icone_classe = ?, imagem_url = ? WHERE id = ?";
        if ($stmt = $conexao->prepare($sql)) {
            $stmt->bind_param("ssissi", $nome, $descricao, $preco, $icone_classe, $imagem_path, $id);
            
            if ($stmt->execute()) {
                // --- NOVO: Registar a ação no log ---
                $admin_id = $_SESSION['admin_id'];
                $admin_username = $_SESSION['admin_username'];
                $acao = "EDITOU_EMBLEMA";
                $detalhes = "$admin_username editou o emblema '$nome' (ID: $id).";
                
                $log_stmt = $conexao->prepare("INSERT INTO admin_logs (admin_id, admin_username, acao, detalhes) VALUES (?, ?, ?, ?)");
                $log_stmt->bind_param("isss", $admin_id, $admin_username, $acao, $detalhes);
                $log_stmt->execute();
                $log_stmt->close();
                // --- FIM DO REGISTO ---
            }
            $stmt->close();
        }
    }
}
header("location: gerenciar_emblemas.php");
exit;
?>