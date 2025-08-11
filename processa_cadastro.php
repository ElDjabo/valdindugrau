<?php
require_once "config.php";

$nome = trim($_POST['nome']);
$username = trim($_POST['username']);
$senha = trim($_POST['senha']);

// Validação do lado do servidor
if(empty($nome) || empty($username) || empty($senha)){
    die("Erro: Todos os campos são obrigatórios.");
}

if(strlen($username) < 4){
    die("Erro: O nome de utilizador deve ter no mínimo 4 caracteres. <a href='cadastro.php'>Tente novamente</a>.");
}

if(!preg_match('/^[a-zA-Z0-9_]+$/', $username)){
    die("Erro: O nome de utilizador pode conter apenas letras, números e underscore (_). <a href='cadastro.php'>Tente novamente</a>.");
}

// Verifica se o utilizador já existe
$sql_check = "SELECT id FROM usuarios WHERE username = ?";
if($stmt_check = $conexao->prepare($sql_check)){
    $stmt_check->bind_param("s", $username);
    $stmt_check->execute();
    $stmt_check->store_result();
    if($stmt_check->num_rows > 0){
        die("Erro: Este nome de utilizador já está em uso. <a href='cadastro.php'>Escolha outro</a>.");
    }
    $stmt_check->close();
}

$senha_hashed = password_hash($senha, PASSWORD_DEFAULT);
$creditos_iniciais = 0; // Novos utilizadores começam com 25 Hero Coins (Créditos)

// A query de inserção agora inclui a coluna 'creditos'
$sql = "INSERT INTO usuarios (nome, username, senha, creditos) VALUES (?, ?, ?, ?)";

if($stmt = $conexao->prepare($sql)){
    $stmt->bind_param("sssi", $nome, $username, $senha_hashed, $creditos_iniciais);
    
    if($stmt->execute()){
        header("location: index.php?status=success_register");
    } else {
        die("Erro ao cadastrar: " . $conexao->error);
    }
    $stmt->close();
}
$conexao->close();
?>