<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: index.php");
    exit;
}
require_once "config.php";

$metodo_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$metodo_id) {
    header("location: metodos.php");
    exit;
}

// 1. Busca os detalhes do método
$stmt_metodo = $conexao->prepare("SELECT m.*, p.name as plan_name FROM metodos m JOIN plans p ON m.plan_id_necessario = p.id WHERE m.id = ?");
$stmt_metodo->bind_param("i", $metodo_id);
$stmt_metodo->execute();
$metodo = $stmt_metodo->get_result()->fetch_assoc();

if (!$metodo) {
    // Se o método não existir, volta para a lista
    header("location: metodos.php");
    exit;
}

// 2. Verifica se o utilizador tem a assinatura necessária e ativa
$user_id = $_SESSION['id'];
$has_access = false;
$stmt_sub = $conexao->prepare("SELECT id FROM subscriptions WHERE user_id = ? AND plan_id = ? AND status = 'active' AND expiration_date > NOW()");
$stmt_sub->bind_param("ii", $user_id, $metodo['plan_id_necessario']);
$stmt_sub->execute();
if ($stmt_sub->get_result()->num_rows > 0) {
    $has_access = true;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <title><?php echo htmlspecialchars($metodo['titulo']); ?> - Hero Métodos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .method-content-wrapper { max-width: 800px; margin: 2rem auto; background: var(--card-dark); padding: 3rem; border-radius: 0.75rem; }
        .method-content-wrapper h1 { font-size: 2.5rem; margin-top: 0; }
        .method-content-wrapper .required-plan { font-size: 1rem; color: var(--primary-color-light); margin: -1.5rem 0 2rem 0; font-weight: bold; }
        .method-content-wrapper .content { line-height: 1.8; color: var(--text-secondary); }
        .locked-content { text-align: center; }
        .locked-content .fas { font-size: 4rem; color: var(--red); margin-bottom: 1.5rem; }
    </style>
</head>
<body>
    <?php include 'menu.php'; ?>
    <main class="container">
        <div class="method-content-wrapper">
            <?php if ($has_access): ?>
                <h1><?php echo htmlspecialchars($metodo['titulo']); ?></h1>
                <div class="required-plan"><i class="fas fa-star"></i> Exclusivo para: <?php echo htmlspecialchars($metodo['plan_name']); ?></div>
                <div class="content">
                    <?php echo $metodo['conteudo']; // O HTML aqui é permitido pois foi inserido pelo admin ?>
                </div>
            <?php else: ?>
                <div class="locked-content">
                    <i class="fas fa-lock"></i>
                    <h1>Acesso Negado</h1>
                    <p class="subtitle">Este conteúdo é exclusivo para assinantes do plano <strong><?php echo htmlspecialchars($metodo['plan_name']); ?></strong>.</p>
                    <p>Faça o upgrade da sua assinatura para ter acesso a este e outros métodos exclusivos!</p>
                    <a href="planos.php" class="button" style="width: auto; padding: 1rem 2rem; margin-top: 1.5rem;">Ver Planos</a>
                </div>
            <?php endif; ?>
        </div>
    </main>
    <footer><p>Desenvolvido por <a href="https://t.me/herometodosfree" target="_blank">Hero Métodos</a> 💜</p></footer>
</body>
</html>