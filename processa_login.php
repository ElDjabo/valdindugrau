<?php
session_start();
require_once "config.php";

$username = trim($_POST['username']);
$senha = trim($_POST['senha']);

if(empty($username) || empty($senha)){
    header("location: index.php?error=Preencha todos os campos");
    exit;
}

$sql = "SELECT id, nome, senha FROM usuarios WHERE username = ?";
if($stmt = $conexao->prepare($sql)){
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();
    
    if($stmt->num_rows == 1){
        $stmt->bind_result($id, $nome, $senha_hashed);
        if($stmt->fetch() && password_verify($senha, $senha_hashed)){
            $_SESSION["loggedin"] = true;
            $_SESSION["id"] = $id;
            // Guardamos tanto o nome de utilizador como o nome real na sessão
            $_SESSION["username"] = $username;
            $_SESSION["nome"] = $nome;
            header("location: painel.php");
        } else {
            header("location: index.php?error=Senha inválida.");
        }
    } else {
        header("location: index.php?error=Utilizador não encontrado.");
    }
    $stmt->close();
}
$conexao->close();
?>